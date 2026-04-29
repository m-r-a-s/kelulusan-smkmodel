<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Carbon\Carbon;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

class AnnouncementController extends Controller
{
    // Tanggal dan waktu pengumuman
    private $releaseDate = '2026-05-04 00:00:00';

    public function index()
    {
        $now = Carbon::now();
        $release = Carbon::parse($this->releaseDate);
        $isReleased = $now->greaterThanOrEqualTo($release);

        return view('welcome', compact('isReleased', 'release'));
    }

    public function check(Request $request)
    {
        // Validasi keamanan backend (cegah bypass form sebelum waktu rilis)
        if (Carbon::now()->lessThan(Carbon::parse($this->releaseDate))) {
            return redirect()->route('home')->with('error', 'Pengumuman belum dibuka!');
        }

        $request->validate([
            'nisn' => 'required|numeric'
        ]);

        $student = Student::where('nisn', $request->nisn)->first();

        if (!$student) {
            return redirect()->route('home')->with('error', 'NISN tidak ditemukan.');
        }

        return view('result', compact('student'));
    }

    public function import(Request $request) 
    {
        Excel::import(new StudentsImport, $request->file('file'));
        return redirect('/')->with('success', 'Data siswa berhasil diimport!');
    }
}

