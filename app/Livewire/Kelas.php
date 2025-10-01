<?php

namespace App\Livewire;

use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Kelas extends Component
{
    public $mataPelajaran = [];

    public function mount()
    {
        // Ambil mata pelajaran berdasarkan guru yang login
        $this->mataPelajaran = MataPelajaran::where('guru_id', Auth::id())->get();
    }

    public function render()
    {
        return view('livewire.kelas', [
            'mataPelajaran' => $this->mataPelajaran,
        ])->layout('components.layouts.dashboard'); 
    }
}
