@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Medical Record Details</div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Patient Name:</label>
                        {{-- Memastikan relasi 'user' ada sebelum mengakses namanya --}}
                        <p><strong>{{ $medicalRecord->user->name ?? 'N/A' }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Doctor Name:</label>
                        {{-- Memastikan relasi 'doctor' ada sebelum mengakses namanya.
                             Jika doctor_id nullable dan belum diisi, akan menampilkan 'N/A'. --}}
                        <p><strong>{{ $medicalRecord->doctor->name ?? 'N/A' }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Record Date:</label>
                        {{-- Memformat tanggal agar lebih mudah dibaca --}}
                        <p><strong>{{ \Carbon\Carbon::parse($medicalRecord->record_date)->format('d F Y') }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diagnosis:</label>
                        <p><strong>{{ $medicalRecord->diagnosis }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Treatment:</label>
                        <p><strong>{{ $medicalRecord->treatment }}</strong></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes:</label>
                        {{-- Jika notes bisa kosong, tampilkan '-' --}}
                        <p><strong>{{ $medicalRecord->notes ?? '-' }}</strong></p>
                    </div>

                    <hr>

                    {{-- Tombol kembali dan edit --}}
                    <a href="{{ route('medical_records.index') }}" class="btn btn-secondary">Back to List</a>
                    {{-- Anda bisa menambahkan tombol edit di sini jika ingin: --}}
                    @if(Auth::check() && (Auth::user()->level == 'admin' || Auth::user()->level == 'doctor'))
                        <a href="{{ route('medical_records.edit', $medicalRecord->id) }}" class="btn btn-primary">Edit Record</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection