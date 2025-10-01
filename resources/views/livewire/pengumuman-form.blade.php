<div>
    <div class="modal-overlay {{ $showModal ? 'modal-open' : 'modal-close' }}">
        <div class="modal-content">
            {{-- Tombol close --}}
            <button wire:click="$dispatch('closeModal')" 
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 cursor-pointer">
                ✖
            </button>

            <h2 class="text-xl font-bold mb-4">Buat Pengumuman</h2>

            <form wire:submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Judul</label>
                    <input type="text" wire:model="judul"
                        class="w-full px-2 py-3 border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                    @error('judul') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium">Isi Pengumuman</label>
                    <textarea wire:model="isi" rows="6"
                        class="w-full px-2 py-3 border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"></textarea>
                    @error('isi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium">Target Kelas (opsional)</label>
                    <select wire:model="target_kelas"
                        class="w-full px-2 py-3 border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                        <option value="">Semua</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
