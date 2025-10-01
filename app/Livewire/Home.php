<?php

namespace App\Livewire;

use App\Models\Pengumuman;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Home extends Component
{
    public $pengumuman;

    public function mount()
    {
        $this->loadPengumuman();
    }

    #[On('delete-pengumuman')]
    public function deletePengumuman($id)
    {
        $p = Pengumuman::find($id ?? -1);

        if (!$p) {
            $this->dispatch('pengumuman-notfound');
            return;
        }

        $p->delete();

        $this->dispatch('pengumuman-deleted');

        $this->dispatch('pengumuman-updated');
    }



    #[On('pengumuman-saved'), On('pengumuman-updated')]
    public function loadPengumuman()
    {
        $user = Auth::user();

        $this->pengumuman = Pengumuman::query()
            ->where(function ($q) use ($user) {
                // filter kelas
                $q->whereNull('target_kelas')
                    ->orWhere('target_kelas', $user->kelas);
            })
            ->where(function ($q) use ($user) {
                // filter gender
                $q->whereNull('target_gender')
                    ->orWhere('target_gender', 'semua')
                    ->orWhere('target_gender', $user->gender);
            })
            ->latest()
            ->get();
    }


    public function render()
    {
        return view('livewire.home')->layout('components.layouts.dashboard');
    }
}
