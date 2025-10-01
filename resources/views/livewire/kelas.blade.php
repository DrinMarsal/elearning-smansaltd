<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold"><i class="fas fa-home text-lg"></i> <span class="ml-2">Kelas</span></h1>
        <img src="{{ asset('/images/logos.png') }}" alt="Logo" class="h-16">
    </div>

    {{-- List Mata Pelajaran --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($mataPelajaran as $mapel)
            <a href="{{ route('kelas.detail', $mapel->id) }}">
                <div class="rounded-lg shadow-md p-4 text-white cursor-pointer hover:scale-105 transition-transform min-h-[240px]"
                    style="background-color: {{ $mapel->warna ?? '#016630 ' }}">
                    <div class="flex justify-between items-start">
                        <h2 class="text-lg font-bold">{{ $mapel->nama }}</h2>
                        <i class="fas fa-ellipsis-v"></i>
                    </div>
                    <p class="mt-2 text-sm">
                        {{ $mapel->deskripsi ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>
            </a>
        @empty
            <p class="text-gray-500">Belum ada mata pelajaran yang Anda ampu.</p>
        @endforelse
    </div>
</div>
