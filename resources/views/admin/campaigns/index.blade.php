@extends('layouts.app')

@section('title', 'Email Campaigns')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h1 class="h3 mb-2">Email Campaigns</h1>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm mb-2">
            + Create Campaign
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($campaigns->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Scheduled</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($campaigns as $campaign)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $campaign->name }}</td>
                            <td>{{ $campaign->subject }}</td>
                            <td>
                                @if($campaign->status === 'draft')
                                    <span class="text-warning fw-semibold">Draft</span>
                                @elseif($campaign->status === 'scheduled')
                                    <span class="text-primary fw-semibold">Scheduled</span>
                                @else
                                    <span class="text-success fw-semibold">Sent</span>
                                @endif
                            </td>
                            <td>{{ $campaign->scheduled_at ? $campaign->scheduled_at->format('d M Y H:i') : '-' }}</td>
                            <td>{{ $campaign->created_at->format('d M Y') }}</td>
                            <td class="d-flex gap-2">

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.campaigns.edit', $campaign->id) }}" 
                                   class="text-decoration-none text-primary">
                                    Edit
                                </a>

                                {{-- Delete Button --}}
                                <form action="{{ route('admin.campaigns.destroy', $campaign->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Delete this campaign?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 m-0 text-danger text-decoration-none">
                                        Delete
                                    </button>
                                </form>


                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $campaigns->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-secondary mt-3">
            No Campaigns found. Click “Create Campaign” to get started.
        </div>
    @endif
</div>
@endsection
