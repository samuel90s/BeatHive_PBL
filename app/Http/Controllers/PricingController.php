<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config as LaravelConfig;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Transaction;

class PricingController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = (string) LaravelConfig::get('midtrans.server_key');
        Config::$isProduction = (bool)   LaravelConfig::get('midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        return view('pricing.index', compact('plans'));
    }

    public function checkout(Request $request)
    {
        $user        = Auth::user();
        $packageSlug = $request->package;

        DB::beginTransaction();
        try {
            $orderId     = 'BH-' . time() . '-' . rand(1000, 9999);
            $amount      = 0;
            $itemDetails = [];
            $orderType   = 'subscription';

            // --- SKENARIO 1: LANGGANAN ---
            if ($packageSlug) {
                $plan = SubscriptionPlan::where('slug', $packageSlug)->firstOrFail();

                if ($plan->price > 0 && $user->package === $packageSlug && $user->hasActivePackage()) {
                    return redirect()->route('pricing.index')
                        ->with('info', 'Paket Anda masih aktif hingga ' . $user->package_expiry_formatted . '.');
                }

                $amount    = $plan->price;
                $orderType = 'subscription';
                $itemDetails[] = [
                    'id'       => $packageSlug,
                    'price'    => (int) $amount,
                    'quantity' => 1,
                    'name'     => substr($plan->name, 0, 50),
                ];
            }
            // --- SKENARIO 2: BELI CART ---
            else {
                $cartItems = CartItem::where('user_id', $user->id)->get();
                if ($cartItems->isEmpty()) {
                    return back()->with('error', 'Keranjang belanja kosong.');
                }

                $orderType = 'purchase';
                $cart = [];
                foreach ($cartItems as $c) {
                    $amount       += $c['price'];
                    $itemDetails[] = [
                        'id'       => $c['item_id'],
                        'price'    => (int) $c['price'],
                        'quantity' => 1,
                        'name'     => substr($c['title'], 0, 40),
                    ];
                    $cart[$c['cart_item_key']] = [
                        'item_id'   => $c['item_id'],
                        'item_type' => $c['item_type'],
                        'license_id'=> $c['sound_license_id'],
                        'title'     => $c['title'],
                        'price'     => $c['price'],
                    ];
                }
            }

            // Buat Midtrans Snap Token
            $snapToken = null;
            if ($amount > 0) {
                $params = [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => (int) $amount,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'email'      => $user->email,
                    ],
                    'item_details' => $itemDetails,
                ];
                $snapToken = Snap::getSnapToken($params);
            }

            // Simpan Order
            $order = Order::create([
                'user_id'    => $user->id,
                'order_id'   => $orderId,
                'type'       => $orderType,
                'package'    => $packageSlug,
                'amount'     => $amount,
                'status'     => ($amount > 0) ? 'pending' : 'success',
                'snap_token' => $snapToken,
            ]);

            // Simpan Item jika Purchase
            if ($orderType === 'purchase') {
                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id'         => $order->id,
                        'sound_license_id' => $item['license_id'] ?? null,
                        'price'            => $item['price'],
                        'track_id'         => ($item['item_type'] === 'track') ? $item['item_id'] : null,
                        'sound_effect_id'  => ($item['item_type'] === 'sfx')   ? $item['item_id'] : null,
                    ]);
                }
                if ($amount == 0) {
                    // Gratis: langsung hapus cart dari DB
                    CartItem::where('user_id', $user->id)->delete();
                    session()->forget('cart');
                }
            }

            // Jika gratis (Rp 0) — aktifkan langsung
            if ($amount == 0 && $packageSlug) {
                $this->activateSubscription($user, $packageSlug);
                DB::commit();
                return redirect()->route('dashboard')
                    ->with('success', 'Paket gratis berhasil diaktifkan!');
            }

            DB::commit();
            return view('payment.checkout', compact('snapToken', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error: ' . $e->getMessage(), ['user_id' => $user->id]);
            return back()->with('error', 'Terjadi kesalahan saat memproses checkout. Silakan coba lagi.');
        }
    }

    /**
     * Webhook dari Midtrans — sumber kebenaran utama pembayaran.
     * Route ini harus public dan dikecualikan dari CSRF.
     */
    public function paymentNotification(Request $request)
    {
        try {
            $notification  = new Notification();
            $orderId       = $notification->order_id;
            $statusCode    = $notification->status_code;
            $grossAmount   = $notification->gross_amount;
            $signatureKey  = $notification->signature_key;
            $transStatus   = $notification->transaction_status;
            $paymentType   = $notification->payment_type;
            $fraudStatus   = $notification->fraud_status ?? 'accept';

            // Verifikasi signature Midtrans
            $serverKey    = LaravelConfig::get('midtrans.server_key');
            $expectedSig  = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
            if ($signatureKey !== $expectedSig) {
                Log::warning('Midtrans webhook: invalid signature', ['order_id' => $orderId]);
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            $order = Order::where('order_id', $orderId)->first();
            if (!$order) {
                Log::error('Midtrans webhook: order not found', ['order_id' => $orderId]);
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Idempotency: skip jika sudah sukses
            if ($order->status === 'success') {
                return response()->json(['message' => 'Already processed']);
            }

            DB::beginTransaction();
            try {
                // Tentukan status baru berdasarkan response Midtrans
                $newStatus = match (true) {
                    in_array($transStatus, ['capture', 'settlement']) && $fraudStatus === 'accept'
                        => 'success',
                    in_array($transStatus, ['pending'])
                        => 'pending',
                    in_array($transStatus, ['deny', 'cancel', 'expire', 'failure'])
                        => 'failed',
                    default => $order->status,
                };

                $order->update([
                    'status'             => $newStatus,
                    'midtrans_response'  => $request->all(),
                ]);

                if ($newStatus === 'success') {
                    if ($order->type === 'subscription') {
                        $this->activateSubscription($order->user, $order->package);
                    } elseif ($order->type === 'purchase') {
                        // Hapus cart dari DB setelah pembayaran sukses
                        CartItem::where('user_id', $order->user_id)->delete();
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Midtrans webhook DB error: ' . $e->getMessage(), ['order_id' => $orderId]);
                return response()->json(['message' => 'Internal error'], 500);
            }

            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            Log::error('Midtrans webhook error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal error'], 500);
        }
    }

    /**
     * Redirect setelah user selesai di halaman Midtrans.
     * TIDAK mengaktifkan apapun — hanya tampil halaman "menunggu konfirmasi".
     * Konfirmasi resmi datang dari paymentNotification (webhook).
     */
    public function paymentFinish(Request $request)
    {
        $order = Order::where('order_id', $request->order_id)->first();
        return view('payment.finish', compact('order'));
    }

    /**
     * Halaman sukses — hanya tampil status dari DB (sudah diupdate webhook).
     */
    public function paymentSuccess(Request $request)
    {
        $order = Order::where('order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return redirect()->route('dashboard')->with('info', 'Order tidak ditemukan.');
        }

        return view('payment.success', compact('order'));
    }

    public function paymentPending(Request $request)
    {
        $order = Order::where('order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();
        return view('payment.pending', compact('order'));
    }

    public function paymentError(Request $request)
    {
        $order = Order::where('order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($order && $order->status === 'pending') {
            $order->update(['status' => 'failed']);
        }

        return view('payment.error', compact('order'));
    }

    private function activateSubscription($user, string $packageSlug): void
    {
        $plan = SubscriptionPlan::where('slug', $packageSlug)->first();
        if ($plan && $user) {
            $user->update([
                'package'              => $packageSlug,
                'package_activated_at' => now(),
                'package_expires_at'   => now()->addDays((int) ($plan->duration_days ?? 30)),
            ]);
        }
    }
}
