@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">My Appointments</h5>
                    </div>
                    <a href="{{ route('appointments.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Create New
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card mb-4 shadow-sm">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="20%">Date & Time</th>
                                        <th width="25%">Doctor</th>
                                        <th width="30%">Purpose</th>
                                        <th width="15%">Status</th>
                                        <th width="10%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($appointments as $appointment)
                                    <tr>
                                        <td>{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date . ' ' . $appointment->appointment_time)->format('d M Y, H:i') : '-' }}</td>
                                        <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                        <td>{{ $appointment->purpose }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($appointment->status == 'Scheduled') bg-info
                                                @elseif($appointment->status == 'Completed') bg-success
                                                @elseif($appointment->status == 'Canceled') bg-danger
                                                @else bg-secondary
                                                @endif">
                                                {{ $appointment->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('appointments.show', $appointment->id) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('appointments.edit', $appointment->id) }}" 
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Are you sure you want to cancel this appointment?')"
                                                            title="Cancel">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            No appointments found. 
                                            <a href="{{ route('appointments.create') }}" class="text-primary">Create one now!</a>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        border: none;
        border-radius: 10px;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
        padding: 1rem 1.5rem;
    }
    
    .table {
        font-size: 0.9rem;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    
    .breadcrumb {
        padding: 0;
        background: transparent;
        margin-bottom: 0;
    }
    
    .breadcrumb-light .breadcrumb-item.active {
        color: #fff;
    }
    
    .breadcrumb-light .breadcrumb-item a {
        color: rgba(255,255,255,.8);
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
    }
    
    .btn-group .btn {
        border-radius: 4px !important;
        margin-right: 5px;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
    }
</style>
@endsection