@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Recipients</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.recipients.create') }}" class="btn btn-primary mb-3">+ Add Recipient</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recipients as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->email }}</td>
                <td>{{ $r->status ? 'Active' : 'Inactive' }}</td>
                <td>
                    <form action="{{ route('admin.recipients.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Delete this recipient?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
<div class="mt-4">
    {{ $recipients->links() }}
</div>
</div>
@endsection
