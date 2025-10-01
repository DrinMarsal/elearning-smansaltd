<div class="min-h-screen flex items-center justify-center bg-cover bg-center" 
     style="background-image: url('/images/bg-login.png')">
    
    <div class="bg-white rounded-2xl shadow-lg p-8 w-[90%] max-w-[400px]">
        {{-- Judul --}}
        <h1 class="text-2xl font-bold text-center mb-6">Welcome!</h1>

        {{-- Form --}}
        <form wire:submit.prevent="login" class="space-y-4">
            {{-- Email --}}
            <div>
                <input type="text" 
                       wire:model="email" 
                       placeholder="Username / E-mail student"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            {{-- Password --}}
            <div>
                <input type="password" 
                       wire:model="password" 
                       placeholder="Password"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            {{-- Tombol --}}
            <button type="submit"
                class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-full transition">
                Masuk
            </button>
        </form>

        {{-- Bantuan --}}
        <p class="text-center text-sm text-gray-500 mt-4">
            Butuh bantuan? <a href="#" class="text-green-700 font-semibold hover:underline">Hubungi admin disini</a>
        </p>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-6">
            Dikembangkan oleh: <br>
            <span class="font-medium text-gray-600">
                Viera Adella, Alvin Afrinaldo, dan Drin Marsal Albari
            </span>
        </p>
    </div>
</div>
