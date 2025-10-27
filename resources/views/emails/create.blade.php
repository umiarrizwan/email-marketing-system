@extends('layouts.app')

@section('title', 'Send New Email')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Send New Email</h1>

    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.emails.send') }}" method="POST">
        @csrf


        <div class="mb-3">
            <label for="email" class="form-label">Recipient Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="subject" class="form-label">Email Subject</label>
            <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}" required>
        </div>

        <div class="mb-4">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="editor" class="form-control" rows="10">{{ old('content') }}</textarea>
        </div>

        <div class="d-flex justify-content-start">
            <button type="submit" class="btn btn-primary px-4 py-2">Send Email</button>
        </div>
    </form>
</div>

<!-- CKEditor -->
@push('scripts')
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor', {
        height: 300
    });
</script>
@endpush

@endsection
