<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PetugasController extends Controller
{
    public function index(){
        if(!session()->has('user') || session('user')->level != 'petugas'){
            return redirect('/login');
        }

        $data = Pengaduan::all(); // ambil data

        return view('petugas.dashboard', compact('data'));
    }
}