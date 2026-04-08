@extends('layouts.master')
@section('content')
<div class="container py-4">
    <h3>Edit Plan: {{ $plan->name }}</h3>
    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST" class="card p-4">
        @csrf @method('PUT')
        <div class="mb-3"><label>Name</label><input type="text" name="name" value="{{ $plan->name }}" class="form-control" required></div>
        <div class="mb-3"><label>Price</label><input type="number" name="price" value="{{ $plan->price }}" class="form-control" required></div>
        <div class="mb-3"><label>Features</label>
            <textarea name="features" class="form-control" rows="4">{{ implode("\n", $plan->features ?? []) }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection