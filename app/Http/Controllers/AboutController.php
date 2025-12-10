<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        return view('about', [
            // Variabel 1: Identitas & Kampus
            'judul' => 'Profil Pengembang',
            'kampus' => 'Institut Teknologi Garut',
            
            // Variabel 2: Deskripsi Tugas
            'deskripsi' => 'Halo! Saya mahasiswa Informatika angkatan 2023. Website ini dibuat sebagai tugas Praktikum Pemrograman Web di tahun 2025. Saya mengambil studi kasus "Sistem Rental Mobil" untuk mendemonstrasikan fitur CRUD (Create, Read, Update, Delete) menggunakan Framework Laravel.',
            
            // Variabel 3: Statistik Mahasiswa (Normal)
            'statistik' => [
                'tahun' => '2025',      // Tahun Sekarang
                'semester' => '4',      // Perkiraan Semester
                'tugas' => 'Web'        // Mata Kuliah
            ]
        ]);
    }
}