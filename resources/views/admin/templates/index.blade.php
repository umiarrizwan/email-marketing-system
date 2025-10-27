{{-- resources/views/admin/templates/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Email Templates')

@section('content')
<div class="container-fluid py-4">

    <!-- Header with title + create button -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h1 class="h3 mb-2 text-black">Email Templates</h1>
        <a href="{{ route('admin.templates.create') }}" 
           class="btn btn-primary btn-sm mb-2">
            + Create New Template
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Templates Table -->
    @if($templates->count() > 0)
<div class="table-responsive bg-light rounded p-3 shadow-sm">
    <table class="table table-light table-hover align-middle mb-0">
        <thead class="table-dark text-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Created</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($templates as $template)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td class="fw-semibold">{{ $template->name }}</td>
                    <td>{{ $template->subject }}</td>
                    <td>{{ $template->created_at->format('d M Y') }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('admin.templates.edit', $template->id) }}" 
                           class="btn btn-outline-primary btn-sm">
                            Edit
                        </a>
                        <form action="{{ route('admin.templates.destroy', $template->id) }}" 
                              method="POST" onsubmit="return confirm('Delete this template?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $templates->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @else
        <div class="alert alert-secondary mt-3">
            No templates found. Click “Create New Template” to get started.
        </div>
    @endif
</div>
@endsection
