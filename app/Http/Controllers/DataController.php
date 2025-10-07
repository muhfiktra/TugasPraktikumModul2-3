<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function form() {
        return view ('form');
    }

    public function proses(Request $request ) {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');
        
        return view('hasil', compact('nama','umur','alamat'));
    }

    public function registrasi(){
        return view ('registrasi');
    }

    public function prosesRegis(Request $request ) {
        $email = $request->input('email');
        $nama = $request->input('nama');
        $password = $request->input('password');
        
        return view('HasilRegistrasi', compact('email','nama','password'));
    }

    
}

