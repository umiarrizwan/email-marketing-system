@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Add New Recipient</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.recipients.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('admin.recipients.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
