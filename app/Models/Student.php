<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input data ke database
    protected $fillable = [
        'nisn',
        'nama',
        'kelas',
        'status',
    ];
}
