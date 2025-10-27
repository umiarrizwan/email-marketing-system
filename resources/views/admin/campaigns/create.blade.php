@extends('layouts.app')

@section('title', 'Create Campaign')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <!-- Changed bg-primary to bg-black -->
                <div class="card-header bg-black text-white">
                    <h4 class="mb-0">Create New Campaign</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.campaigns.store') }}" method="POST">
                        @csrf

                        <!-- Campaign Name -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Campaign Name</label>
                            <input type="text" name="title" id="title" class="form-control" 
                                   value="{{ old('title') }}" placeholder="Enter campaign name" required>
                        </div>

                        <!-- Select Template -->
                        <div class="mb-3">
                            <label for="template_id" class="form-label">Select Template</label>
                            <select name="template_id" id="template_id" class="form-select" required>
                                <option value="">-- Select Template --</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                        {{ $template->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select Recipients -->
                        <div class="mb-3">
                            <label for="recipients" class="form-label">Recipients</label>
                            <select name="recipients[]" id="recipients" class="form-select" multiple required>
                                @foreach($recipients as $recipient)
                                    <option value="{{ $recipient->id }}" {{ in_array($recipient->id, old('recipients', [])) ? 'selected' : '' }}>
                                        {{ $recipient->email }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple recipients</small>
                        </div>

                        <!-- Campaign Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Campaign Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Save as Draft</option>
                                <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Schedule</option>
                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Send Now</option>
                            </select>
                        </div>

                        <!-- Schedule Date & Time -->
                        <div class="mb-3" id="schedule_datetime_group" style="display: none;">
                            <label for="scheduled_at" class="form-label">Schedule Date & Time</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at" 
                                   class="form-control" value="{{ old('scheduled_at') }}">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <!-- Changed btn-primary to btn-dark -->
                            <button type="submit" class="btn btn-dark btn-lg">Create Campaign</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script to toggle schedule field -->
@push('scripts')
<script>
    const statusSelect = document.getElementById('status');
    const scheduleGroup = document.getElementById('schedule_datetime_group');

    function toggleScheduleField() {
        if (statusSelect.value === 'scheduled') {
            scheduleGroup.style.display = 'block';
        } else {
            scheduleGroup.style.display = 'none';
        }
    }

    statusSelect.addEventListener('change', toggleScheduleField);
    document.addEventListener('DOMContentLoaded', toggleScheduleField);
</script>
@endpush
@endsection
