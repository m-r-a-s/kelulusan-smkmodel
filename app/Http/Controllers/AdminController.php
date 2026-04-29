<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function index()
    {
        // Menampilkan semua siswa, diurutkan dari yang terbaru
        $students = Student::orderBy('created_at', 'desc')->get();
        return view('admin.index', compact('students'));
    }

    public function store(Request $request)
    {
        // Validasi dan tambah data manual 1 per 1
        $request->validate([
            'nisn' => 'required|numeric|unique:students',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:50',
            'status' => 'required|in:Lulus,Tidak Lulus',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function import(Request $request)
    {
        // Validasi file Excel
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv,txt'
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        return redirect()->route('admin.index')->with('success', 'Data Excel berhasil diimport!');
    }

    public function destroy(Student $student)
    {
        // Hapus data
        $student->delete();
        return redirect()->route('admin.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
