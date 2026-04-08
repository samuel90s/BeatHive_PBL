@extends('layouts.master')
@section('title', 'Plans')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Subscription Plans</h3>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">Add Plan</a>
    </div>
    <table class="table table-bordered bg-white">
        <thead><tr><th>Name</th><th>Slug</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
            @foreach($plans as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->slug }}</td>
                <td>Rp {{ number_format($p->price) }}</td>
                <td><a href="{{ route('admin.plans.edit', $p->id) }}" class="btn btn-sm btn-info">Edit</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection