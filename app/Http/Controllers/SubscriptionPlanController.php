<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function index() {
        $plans = SubscriptionPlan::all();
        // Sesuai gambar: resources/views/admin/plans.blade.php
        return view('admin.plans', compact('plans'));
    }

    public function create() {
        // Sesuai gambar: resources/views/admin/plans_create.blade.php
        return view('admin.plans_create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:subscription_plans',
            'price' => 'required|numeric',
            'features' => 'nullable'
        ]);
        
        // Konversi fitur baris baru ke array jika perlu (tergantung model cast)
        // Jika model Anda meng-cast 'features' => 'array', kode ini valid:
        if($request->features) {
            $data['features'] = explode("\n", str_replace("\r", "", $request->features));
        }
        
        SubscriptionPlan::create($data);
        return redirect()->route('admin.plans.index')->with('success', 'Plan created');
    }

    public function edit(SubscriptionPlan $plan) {
        // Sesuai gambar: resources/views/admin/plans_edit.blade.php
        return view('admin.plans_edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan) {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'features' => 'nullable'
        ]);

        if($request->features) {
            $data['features'] = explode("\n", str_replace("\r", "", $request->features));
        }

        $plan->update($data);
        return redirect()->route('admin.plans.index')->with('success', 'Plan updated');
    }
    
    public function destroy(SubscriptionPlan $plan) {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted');
    }
}