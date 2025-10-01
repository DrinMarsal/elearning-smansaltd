<div> 
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold"><i class="fas fa-home text-lg"></i> <span class="ml-2">Home</span></h1>
        <img src="{{ asset('/images/logos.png') }}" alt="Logo" class="h-16">
    </div>

    {{-- List pengumuman --}}
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Pengumuman</h1>

            {{-- Tombol tambah pengumuman (hanya guru/admin) --}}
            @if(Auth::user()->role !== 'siswa')
                <button 
                    wire:click="$dispatch('openModal')" 
                    class="flex items-center px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 cursor-pointer">
                    <i class="fas fa-plus mr-2"></i> Tambah
                </button>
            @endif
        </div>

        {{-- Modal pengumuman form --}}
        @livewire('pengumuman-form')

        {{-- List pengumuman --}}
        <div class="mt-6 space-y-4">
            @forelse($pengumuman as $p)
                <div class="bg-white shadow rounded p-4 px-6">
                    <h2 class="font-semibold text-lg">{{ $p->judul }}</h2>
                    <p class="text-sm text-gray-500 mb-4">
                        {{ Carbon\Carbon::parse($p->created_at)->format('M j') }}
                    </p>
                    <p class="text-gray-700 text-sm">{!! nl2br(e($p->isi)) !!}</p>

                    @if ($p->created_by == Auth::id())
                        <div class="flex items-end justify-end">
                            <button wire:click="$dispatch('deletePengumuman', {id: {{ $p->id }}})" 
                                class="flex items-center px-2 py-2 bg-red-600 text-white text-xs rounded hover:bg-red-700 cursor-pointer">
                                <i class="fas fa-trash mr-2"></i> Hapus
                            </button>
                        </div>
                    @endif
                </div>
                
            @empty
                <p class="text-gray-500">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </div>

    @script
    <script>
        $wire.on('pengumuman-saved', () => {
            showToast({
                title: "Berhasil menambahkan pengumuman!"
            });
        });

        $wire.on('deletePengumuman', (id) => {
            showPrompt({
                title: "Apakah anda yakin"
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.dispatch("delete-pengumuman", id)
                }
            });
        });
    

        $wire.on('pengumuman-deleted', () => {
            showToast({
                title: "Berhasil menghapus pengumuman!"
            });
        });

        $wire.on('pengumuman-notfound', () => {
            showToast({
                title: "Pengumuman tidak ditemukan!",
                type: "error"
            });
        });
    </script>        
    @endscript
</div>
