<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class PengumumanForm extends Component
{
    public $judul;
    public $isi;
    public $target_kelas;
    public $target_gender;
    public $showModal = false;
    public $closeModal = false;

    protected $rules = [
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'target_kelas' => 'nullable|string',
        'target_gender' => 'nullable|in:laki-laki,perempuan,semua',
    ];


    #[On('openModal')]
    public function openModal()
    {
        $this->showModal = true;
        $this->closeModal = false;
    }

    public function submit()
    {
        $this->validate();

        Pengumuman::create([
            'judul' => $this->judul,
            'isi' => $this->isi,
            'target_kelas' => $this->target_kelas,
            'target_gender' => $this->target_gender,
            'created_by' => Auth::id(),
        ]);

        $this->reset(['judul', 'isi', 'target_kelas', 'target_gender']);

        $this->dispatch('pengumuman-updated');

        $this->closeModal();

        $this->dispatch('pengumuman-saved');
    }

    #[On('closeModal')]
    public function closeModal()
    {
        $this->closeModal = true;
        sleep(0.5);

        $this->showModal = false;
        $this->closeModal = false;
    }

    public function render()
    {
        return view('livewire.pengumuman-form');
    }
}
