@extends('layouts.master')
@section('title', 'Revenue')
@section('content')
<div class="container py-4">
    <h3>Revenue Dashboard</h3>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card bg-success text-white p-3">
                <h5>Total Revenue</h5>
                <h2>Rp {{ number_format($totalRevenue) }}</h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-info text-white p-3">
                <h5>This Month</h5>
                <h2>Rp {{ number_format($monthlyRevenue) }}</h2>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Recent Orders</div>
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>User</th><th>Type</th><th>Amount</th></tr></thead>
            <tbody>
                @foreach($recentOrders as $o)
                <tr>
                    <td>{{ $o->created_at->format('d M Y') }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td>{{ $o->type }}</td>
                    <td>Rp {{ number_format($o->amount) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection