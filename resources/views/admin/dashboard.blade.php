@extends('layouts.app')

@section('content')
<div class="container py-5">

    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1 class="fw-bold mb-0">Admin Dashboard</h1>
        <a href="{{ route('admin.emails.create') }}" class="btn btn-gradient shadow-sm px-4 py-2">
            Send New Email
        </a>
    </div>

    <!-- Main Stats -->
    <div class="row g-4 mb-4">
        <!-- Total Recipients -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="icon-circle bg-primary mb-3">
                        <i class="bi bi-people fs-3 text-white"></i>
                    </div>
                    <h5 class="card-title text-muted">Total Recipients</h5>
                    <p class="display-5 fw-bold">{{ \App\Models\Recipient::count() }}</p>
                    <a href="{{ route('admin.recipients.index') }}" class="btn btn-outline-primary mt-auto">Manage</a>
                </div>
            </div>
        </div>

        <!-- Email Templates -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="icon-circle bg-success mb-3">
                        <i class="bi bi-file-earmark-text fs-3 text-white"></i>
                    </div>
                    <h5 class="card-title text-muted">Email Templates</h5>
                    <p class="display-5 fw-bold">{{ \App\Models\EmailTemplate::count() ?? 0 }}</p>
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-outline-success mt-auto">Manage</a>
                </div>
            </div>
        </div>

        <!-- Campaigns -->
        <div class="col-md-4">
            <div class="card dashboard-card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="icon-circle bg-warning mb-3">
                        <i class="bi bi-megaphone fs-3 text-white"></i>
                    </div>
                    <h5 class="card-title text-muted">Campaigns</h5>
                    <p class="display-5 fw-bold">{{ \App\Models\Campaign::count() ?? 0 }}</p>
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-warning mt-auto">Manage</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="row g-4">
        <!-- Active Users -->
        <div class="col-md-6">
            <div class="card dashboard-card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="icon-circle bg-info mb-3">
                        <i class="bi bi-person-check fs-3 text-white"></i>
                    </div>
                    <h5 class="card-title text-muted">Active Users</h5>
                    <p class="display-6 fw-bold">{{ \App\Models\User::where('active', 1)->count() ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Campaigns -->
        <div class="col-md-6">
            <div class="card dashboard-card text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <div class="icon-circle bg-danger mb-3">
                        <i class="bi bi-hourglass-split fs-3 text-white"></i>
                    </div>
                    <h5 class="card-title text-muted">Pending Campaigns</h5>
                    <p class="display-6 fw-bold">{{ \App\Models\Campaign::where('status', 'pending')->count() ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Extra Styling -->
<style>
    .btn-gradient {
        background: linear-gradient(45deg, #4e73df, #1cc88a);
        color: #fff;
        border: none;
        transition: 0.3s ease;
    }
    .btn-gradient:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    .dashboard-card {
        border: none;
        border-radius: 1rem;
        transition: all 0.3s ease;
        background: #fff;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    body {
        background: #f8f9fc;
    }
</style>

<!-- Bootstrap Icons (if not already included) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
@endsection
