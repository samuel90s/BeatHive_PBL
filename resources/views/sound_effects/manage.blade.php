@extends('layouts.master')
@section('title', 'Manage My SFX')

@section('content')
<div class="container content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>My Sound Effects</h3>
        <a href="{{ route('sound_effects.create') }}" class="btn btn-primary">
            <i class="bi bi-cloud-upload me-2"></i>Upload SFX
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Category</th>
                        <th>Preview</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sounds as $sfx)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $sfx->title }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $sfx->category->name ?? 'Uncategorized' }}</span>
                            @if($sfx->subcategory)
                                <small class="text-muted d-block">{{ $sfx->subcategory->name }}</small>
                            @endif
                        </td>
                        <td>
                            <audio controls src="{{ $sfx->preview_url }}" style="height: 30px; width: 120px;"></audio>
                        </td>
                        <td>
                            @if($sfx->status == 'approved')
                                <span class="badge bg-success">Live</span>
                            @elseif($sfx->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($sfx->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('sound_effects.edit', $sfx->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('sound_effects.destroy', $sfx->id) }}" method="POST" onsubmit="return confirm('Delete?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">No sound effects uploaded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $sounds->links() }}</div>
    </div>
</div>
@endsection