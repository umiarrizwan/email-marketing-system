@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                 <div class="card-header bg-black text-white">
                    <h4 class="mb-0">Edit Campaign</h4>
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

                    <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Campaign Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Campaign Name</label>
                            <input type="text" name="name" id="name" class="form-control" 
                                value="{{ old('name', $campaign->name) }}" required>
                        </div>

                        <!-- Email Template -->
                        <div class="mb-3">
                            <label for="template_id" class="form-label">Email Template</label>
                            <select name="template_id" id="template_id" class="form-select" required>
                                <option value="">-- Select Template --</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" 
                                        {{ $campaign->template_id == $template->id ? 'selected' : '' }}>
                                        {{ $template->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Recipients -->
                        <div class="mb-3">
                            <label for="recipients" class="form-label">Recipients</label>
                            <select name="recipients[]" id="recipients" class="form-select" multiple required>
                                @foreach($recipients as $recipient)
                                    <option value="{{ $recipient->id }}"
                                        {{ in_array($recipient->id, old('recipients', $campaign->recipients ?? [])) ? 'selected' : '' }}>
                                        {{ $recipient->email }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
                        </div>

                        <!-- Campaign Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Campaign Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="draft" {{ $campaign->status === 'draft' ? 'selected' : '' }}>Save as Draft</option>
                                <option value="scheduled" {{ $campaign->status === 'scheduled' ? 'selected' : '' }}>Schedule</option>
                                <option value="published" {{ $campaign->status === 'published' ? 'selected' : '' }}>Send Now</option>
                            </select>
                        </div>

                        <!-- Schedule Date & Time -->
                        <div class="mb-3" id="schedule_datetime_group" style="{{ $campaign->status === 'scheduled' ? '' : 'display: none;' }}">
                            <label for="scheduled_at" class="form-label">Schedule Date & Time</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at" 
                                   class="form-control" 
                                   value="{{ old('scheduled_at', $campaign->scheduled_at ? \Carbon\Carbon::parse($campaign->scheduled_at)->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        <!-- Save Button -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Update Campaign</button>
                            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toggle schedule datetime field -->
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
