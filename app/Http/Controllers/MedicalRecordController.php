<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Opsi: Anda bisa menambahkan middleware 'can:manage-medical-records' di sini jika Anda punya Gate/Policy yang relevan
        // $this->middleware('can:manage-medical-records')->except(['index', 'show', 'myMedicalRecordsIndex', 'myMedicalRecordsShow']);
    }

    public function index()
    {
        $medicalRecords = MedicalRecord::with('user', 'doctor')->paginate(10);
        
        return view('medical_records.index', compact('medicalRecords'));
    }

    public function create()
    {
        $patients = User::where('level', 'user')->get();
        $doctors = User::where('level', 'doctor')->get();
        return view('medical_records.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        

        $request->validate([
            'user_id' => 'required|exists:users,id', // Harus ada di tabel users
            'doctor_id' => 'nullable|exists:users,id', // Opsional, harus ada di tabel users
            'record_date' => 'required|date',
            'diagnosis' => 'required|string|max:255', // Tambah max:255 jika perlu
            'treatment' => 'required|string', // KONSISTENKAN DENGAN NAMA FIELD DI FORM ANDA
            'notes' => 'nullable|string',
        ]);

        MedicalRecord::create([
            'user_id' => $request->user_id,
            'doctor_id' => $request->doctor_id,
            'record_date' => $request->record_date,
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment, // KONSISTENKAN DENGAN NAMA FIELD DI FORM ANDA
            'notes' => $request->notes,
        ]);

        return redirect()->route('medical_records.index')->with('success', 'Rekam medis berhasil ditambahkan!');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $user = Auth::user();

        return view('medical_records.show', compact('medicalRecord'));
        
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = User::where('level', 'user')->get();
        $doctors = User::where('level', 'doctor')->get();
        return view('medical_records.edit', compact('medicalRecord', 'patients', 'doctors'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'doctor_id' => 'nullable|exists:users,id',
            'record_date' => 'required|date',
            'diagnosis' => 'required|string|max:255', // Tambah max:255 jika perlu
            'treatment' => 'required|string', // KONSISTENKAN DENGAN NAMA FIELD DI FORM ANDA
            'notes' => 'nullable|string',
        ]);

        $medicalRecord->update([
            'user_id' => $request->user_id,
            'doctor_id' => $request->doctor_id,
            'record_date' => $request->record_date,
            'diagnosis' => $request->diagnosis,
            'treatment' => $request->treatment, // KONSISTENKAN DENGAN NAMA FIELD DI FORM ANDA
            'notes' => $request->notes,
        ]);

        return redirect()->route('medical_records.index')->with('success', 'Rekam medis berhasil diperbarui!');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical_records.index')->with('success', 'Rekam medis berhasil dihapus!');
    }
}