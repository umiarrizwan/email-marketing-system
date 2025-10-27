@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ isset($template) ? 'Edit Template' : 'Create New Template' }}</h1>

    <form id="templateForm" method="POST"
          action="{{ isset($template) ? route('admin.templates.update', $template->id) : route('admin.templates.store') }}">
        @csrf
        @if(isset($template))
            @method('PUT')
        @endif

        <!-- Template Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Template Name</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $template->name ?? '') }}" required>
        </div>

        <!-- Subject -->
        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" id="subject" name="subject" class="form-control"
                   value="{{ old('subject', $template->subject ?? '') }}" required>
        </div>

        <!-- Hidden fields for Unlayer -->
        <input type="hidden" name="html" id="htmlInput">
        <input type="hidden" name="design" id="designInput">

        <!-- Unlayer Editor -->
        <div class="mb-3">
            <label class="form-label">Content</label>
            <div id="editor" style="height: 600px; border: 1px solid #ccc; border-radius: 4px;"></div>
        </div>

        <button type="submit" id="submitBtn" class="btn btn-success">
            {{ isset($template) ? 'Update Template' : 'Save Template' }}
        </button>
        <a href="{{ route('admin.templates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Unlayer Editor Script -->
<script src="https://editor.unlayer.com/embed.js"></script>
<script>
    const form = document.getElementById('templateForm');
    const submitBtn = document.getElementById('submitBtn');
    const htmlInput = document.getElementById('htmlInput');
    const designInput = document.getElementById('designInput');

    // Initialize Unlayer editor
    unlayer.init({
        id: 'editor',
        displayMode: 'email'
    });

    //  Load existing design when editing
    @if(!empty($template->design ?? ''))
        try {
            const designData = @json(json_decode($template->design));
            if (designData) {
                unlayer.loadDesign(designData);
            }
        } catch (e) {
            console.error('Failed to load template design:', e);
        }
    @endif

    // Handle form submission
    const handleSubmit = function(e) {
        e.preventDefault();
        submitBtn.disabled = true;

        // Save Unlayer design JSON
        unlayer.saveDesign(function(design) {
            if (!design || Object.keys(design).length === 0) {
                alert('Please add content to your email template before saving.');
                submitBtn.disabled = false;
                return;
            }
            designInput.value = JSON.stringify(design);

            // Export Unlayer HTML
            unlayer.exportHtml(function(data) {
                if (!data.html || data.html.trim() === '') {
                    alert('Email HTML cannot be empty.');
                    submitBtn.disabled = false;
                    return;
                }
                htmlInput.value = data.html;

                console.log(' Design JSON saved:', designInput.value);
                console.log('HTML saved:', htmlInput.value);

                form.submit();
            });
        });
    };

    // Attach submit handler
    form.addEventListener('submit', handleSubmit);

    // Prevent accidental Enter submit
    form.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
        }
    });
</script>
@endsection
