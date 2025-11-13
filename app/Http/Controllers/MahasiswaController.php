<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use stdClass;

class MahasiswaController extends Controller
{
    public function index()
    {
        // ==================2==================
        // - Buat object mahasiswa dengan data dummy (nama, nim, email, jurusan, fakultas, foto)
        
        $mahasiswa = new stdClass();
        $mahasiswa->nama = "Hafiz Fadilah";
        $mahasiswa->nim = "102042400106";
        $mahasiswa->email = "hafizfadilah2701@gmail.com";
        $mahasiswa->jurusan = "Sistem Informasi";
        $mahasiswa->fakultas = "Fakultas Rekayasa Industri";
        $mahasiswa->foto = "https://i.imghippo.com/files/qda6189fE.jpeg"; // URL foto placeholder

        // - Kirim object tersebut ke view 'profil'
        
        return view('profil', ['mahasiswa' => $mahasiswa]);
    }
}