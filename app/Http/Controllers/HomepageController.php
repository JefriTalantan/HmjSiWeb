<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index(){
        $anggotas = Anggota::all();
        return view ('welcome', compact('anggotas'));
    }
}
