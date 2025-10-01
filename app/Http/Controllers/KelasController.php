<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
{

    public function detail($id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        return view('kelas.detail', compact('mapel'));
    }

    

}
