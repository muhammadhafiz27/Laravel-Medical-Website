<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $appointments = collect();

        $appointments = Appointment::with('user', 'doctor')->get(); 

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $user = Auth::user();

        $patients = User::where('level', 'user')->get();

        $doctors = User::where('level', 'doctor')->get();

        return view('appointments.create', compact('patients', 'doctors'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id', 
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'purpose' => 'nullable|string|max:255', 
            'status' => 'required|string|in:Scheduled,Completed,Canceled',
        ]);

        Appointment::create($request->all());

        $message = (Auth::user()->level == 'patient') ? 'Janji temu berhasil dibuat!' : 'Janji temu berhasil ditambahkan!';
        return redirect()->route('appointments.index')->with('success', $message);
    }

    public function show(Appointment $appointment)
    {
        $user = Auth::user();

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $user = Auth::user();

        $patients = User::where('level', 'user')->get();

        $doctors = User::where('level', 'doctor')->get();
        
        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'purpose' => 'nullable|string|max:255',
            'status' => 'required|string|in:Scheduled,Completed,Canceled',
        ]);

        $appointment->update($request->all());

        $message = (Auth::user()->level == 'patient') ? 'Janji temu berhasil diperbarui!' : 'Janji temu berhasil diperbarui!';
        return redirect()->route('appointments.index')->with('success', $message);
    }

    public function destroy(Appointment $appointment)
    {
        $user = Auth::user();

        $appointment->delete();

        $message = (Auth::user()->level == 'patient') ? 'Janji temu berhasil dibatalkan!' : 'Janji temu berhasil dihapus!';
        return redirect()->route('appointments.index')->with('success', $message);
    }

}