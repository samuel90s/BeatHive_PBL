@extends('layouts.master')
@section('content')
<div class="container py-4">
    <h3>Create Plan</h3>
    <form action="{{ route('admin.plans.store') }}" method="POST" class="card p-4">
        @csrf
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Slug</label><input type="text" name="slug" class="form-control" required></div>
        <div class="mb-3"><label>Price</label><input type="number" name="price" class="form-control" required></div>
        <div class="mb-3"><label>Features (per line)</label><textarea name="features" class="form-control" rows="4"></textarea></div>
        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection