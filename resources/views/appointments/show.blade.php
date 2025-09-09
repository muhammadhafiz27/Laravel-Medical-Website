@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Appointment Details</h5>
                    <div>
                        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-light">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6>Patient Information</h6>
                                <div class="border p-3 rounded">
                                    <p class="mb-1"><strong>Name:</strong> {{ $appointment->user->name }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $appointment->user->email }}</p>
                                    <p class="mb-0"><strong>Phone:</strong> {{ $appointment->user->profile->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6>Doctor Information</h6>
                                <div class="border p-3 rounded">
                                    <p class="mb-1"><strong>Name:</strong> {{ $appointment->doctor->name }}</p>
                                    <p class="mb-1"><strong>Specialization:</strong> {{ $appointment->doctor->specialization ?? 'General' }}</p>
                                    <p class="mb-0"><strong>Phone:</strong> {{ $appointment->doctor->profile->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h6>Appointment Details</h6>
                        <div class="border p-3 rounded">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Date & Time:</strong> 
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date . ' ' . $appointment->appointment_time)->format('d M Y, H:i') }}
                                    </p>
                                    <p class="mb-1"><strong>Status:</strong>
                                        <span class="badge 
                                            @if($appointment->status == 'Scheduled') bg-info
                                            @elseif($appointment->status == 'Completed') bg-success
                                            @elseif($appointment->status == 'Canceled') bg-danger
                                            @else bg-secondary
                                            @endif">
                                            {{ $appointment->status }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Created At:</strong> 
                                        {{ $appointment->created_at->format('d M Y, H:i') }}
                                    </p>
                                    <p class="mb-1"><strong>Last Updated:</strong> 
                                        {{ $appointment->updated_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <p class="mb-1"><strong>Purpose:</strong></p>
                                <div class="border p-2 rounded bg-light">
                                    {{ $appointment->purpose ?? 'No specific purpose provided' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Appointment
                        </a>
                    
                        <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                <i class="fas fa-trash-alt"></i> Cancel Appointment
                            </button>
                        </form>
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
    
    .border {
        border-radius: 8px;
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
        font-size: 0.9em;
    }
    
    h6 {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #2c3e50;
    }
    
    .btn {
        border-radius: 5px;
    }
</style>
@endsection