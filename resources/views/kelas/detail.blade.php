<x-layouts.dashboard>
    <div class="p-6">
        <h1 class="text-2xl font-bold">{{ $mapel->nama }}</h1>
        <p class="text-gray-600">{{ $mapel->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

        {{-- Tabs --}}
        <ul class="flex border-b mt-4">
            <li class="-mb-px mr-1">
                <a class="bg-white inline-block py-2 px-4 text-blue-500 font-semibold" href="#">Materi</a>
            </li>
            <li class="mr-1">
                <a class="bg-white inline-block py-2 px-4 text-gray-500 hover:text-blue-500" href="#">Tugas</a>
            </li>
            <li class="mr-1">
                <a class="bg-white inline-block py-2 px-4 text-gray-500 hover:text-blue-500" href="#">Anggota</a>
            </li>
            <li class="mr-1">
                <a class="bg-white inline-block py-2 px-4 text-gray-500 hover:text-blue-500" href="#">Nilai</a>
            </li>
        </ul>

        <div class="mt-4">
            <p>Konten untuk {{ $mapel->nama }} akan muncul di sini.</p>
        </div>
    </div>
</x-layouts.dashboard>