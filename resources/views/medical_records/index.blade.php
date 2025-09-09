    @extends('layouts.app')

    @section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Medical Records List</h5>
                        <a href="{{ route('medical_records.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Add New Record
                        </a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($medicalRecords->isEmpty())
                            <div class="alert alert-info">
                                No medical records found. 
                                <a href="{{ route('medical_records.create') }}" class="alert-link">Add one now!</a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">ID</th>
                                            <th width="15%">Patient</th>
                                            <th width="15%">Doctor</th>
                                            <th width="10%">Date</th>
                                            <th width="30%">Diagnosis</th>
                                            <th width="25%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($medicalRecords as $record)
                                            <tr>
                                                <td>{{ $record->id }}</td>
                                                <td>{{ $record->user->name ?? 'N/A' }}</td>
                                                <td>{{ $record->doctor->name ?? 'N/A' }}</td>
                                                <td>{{ \Carbon\Carbon::parse($record->record_date)->format('d M Y') }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($record->diagnosis, 50) }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('medical_records.show', $record->id) }}" 
                                                        class="btn btn-sm btn-outline-primary"
                                                        title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('medical_records.edit', $record->id) }}" 
                                                        class="btn btn-sm btn-outline-secondary"
                                                        title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('medical_records.destroy', $record->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    onclick="return confirm('Are you sure you want to delete this record?')"
                                                                    title="Delete">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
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
        
        .btn-group .btn {
            border-radius: 4px !important;
            margin-right: 5px;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
        }
        
        .alert {
            border-radius: 8px;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
    </style>
    @endsection