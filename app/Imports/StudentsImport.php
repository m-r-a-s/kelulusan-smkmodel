<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;

class StudentsImport implements ToModel, WithStartRow, WithCustomCsvSettings
{
    /**
     * Memulai pembacaan data dari baris ke-2
     * (Baris 1 yang berisi header 'nisn, nama, kelas, status' akan dilewati)
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
     * Memaksa sistem membaca CSV dengan pemisah koma
     */
    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ','
        ];
    }

    public function model(array $row)
    {
        // Mencegah error jika ada baris kosong di bagian bawah file Excel
        if (!isset($row[0]) || $row[0] == null) {
            return null;
        }

        return new Student([
            'nisn'   => $row[0], // Kolom A
            'nama'   => $row[1], // Kolom B
            'kelas'  => $row[2], // Kolom C
            'status' => $row[3], // Kolom D
        ]);
    }
}