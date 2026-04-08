<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Track;
use App\Models\SoundEffect;
use App\Models\SoundLicense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCartItems();
        return view('cart.index', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'item_id'    => 'required|integer',
            'item_type'  => 'required|in:track,sfx',
            'license_id' => 'required|exists:sound_licenses,id',
        ]);

        $license = SoundLicense::findOrFail($request->license_id);

        if ($request->item_type === 'track') {
            $item   = Track::findOrFail($request->item_id);
            $title  = $item->title;
            $artist = $item->artist;
            $cover  = $item->cover_url;
        } else {
            $item   = SoundEffect::findOrFail($request->item_id);
            $title  = $item->title;
            $artist = 'Sound Effect';
            $cover  = asset('assets/compiled/svg/sound-wave.svg');
        }

        $cartItemKey = "{$request->item_type}-{$item->id}-{$license->id}";

        // Cek sudah ada di cart DB
        $exists = CartItem::where('user_id', Auth::id())
            ->where('cart_item_key', $cartItemKey)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Item ini sudah ada di keranjang.');
        }

        CartItem::create([
            'user_id'          => Auth::id(),
            'cart_item_key'    => $cartItemKey,
            'item_type'        => $request->item_type,
            'item_id'          => $item->id,
            'sound_license_id' => $license->id,
            'title'            => $title,
            'artist'           => $artist,
            'cover_url'        => $cover,
            'license_name'     => $license->name,
            'price'            => $license->price,
        ]);

        return back()->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    public function remove(string $key)
    {
        CartItem::where('user_id', Auth::id())
            ->where('cart_item_key', $key)
            ->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    /**
     * Ambil cart dari DB dan format ke array yang sama seperti session cart lama.
     * Ini menjaga kompatibilitas dengan PricingController yang membaca 'cart' dari session.
     */
    public function syncToSession(): void
    {
        $items = CartItem::where('user_id', Auth::id())->get();
        $cart  = [];

        foreach ($items as $item) {
            $cart[$item->cart_item_key] = [
                'item_id'      => $item->item_id,
                'item_type'    => $item->item_type,
                'title'        => $item->title,
                'artist'       => $item->artist,
                'cover_url'    => $item->cover_url,
                'license_id'   => $item->sound_license_id,
                'license_name' => $item->license_name,
                'price'        => $item->price,
            ];
        }

        session()->put('cart', $cart);
    }

    /**
     * Ambil cart items dari DB (sebagai array).
     */
    private function getCartItems(): array
    {
        $items = CartItem::where('user_id', Auth::id())->get();
        $cart  = [];

        foreach ($items as $item) {
            $cart[$item->cart_item_key] = [
                'item_id'      => $item->item_id,
                'item_type'    => $item->item_type,
                'title'        => $item->title,
                'artist'       => $item->artist,
                'cover_url'    => $item->cover_url,
                'license_id'   => $item->sound_license_id,
                'license_name' => $item->license_name,
                'price'        => $item->price,
            ];
        }

        return $cart;
    }
}
