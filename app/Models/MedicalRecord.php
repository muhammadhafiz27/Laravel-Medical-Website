<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'record_date',
        'diagnosis',
        'treatment',
        'notes',
    ];

    // Relasi ke pasien (user dengan level 'user')
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke dokter (user dengan level 'doctor')
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}