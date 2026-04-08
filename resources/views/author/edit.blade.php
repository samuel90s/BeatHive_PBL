@extends('layouts.master')

@section('title', 'Edit Author – BeatHive')

@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Edit Author</h5>
      <a href="{{ route('author.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>

    <div class="card-body">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- PENTING: Tambahkan enctype="multipart/form-data" --}}
      <form method="POST" action="{{ route('author.update', $author->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          {{-- Avatar Upload Field --}}
          <div class="col-12">
             <label class="form-label">Profile Picture</label>
             <div class="d-flex align-items-center gap-3">
                @if($author->avatar)
                    {{-- Preview Current Avatar --}}
                    <img src="{{ asset('storage/' . str_replace('storage/', '', $author->avatar)) }}" 
                         alt="Current" class="rounded-circle" 
                         style="width: 60px; height: 60px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" 
                         style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill fs-4"></i>
                    </div>
                @endif
                
                {{-- Input File --}}
                <div class="w-50">
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                    <small class="text-muted" style="font-size: 0.8rem">Leave empty to keep current picture.</small>
                </div>
             </div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $author->name) }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required value="{{ old('username', $author->username) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $author->email) }}">
          </div>

          {{-- Optional: change password --}}
          <div class="col-md-6">
            <label class="form-label">New Password (optional)</label>
            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
          </div>

          {{-- Status --}}
          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ old('status', $author->status) ? 'checked' : '' }}>
              <label class="form-check-label" for="status">Active</label>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button class="btn btn-primary">
            <i class="bi bi-save"></i> Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection