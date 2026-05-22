<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-xl shadow border border-gray-150 p-6 md:p-8">
        <h1 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
            👤 Pengaturan Profil
        </h1>

        @if (session('message'))
            <div class="mb-6 text-green-500 font-bold bg-green-50 border border-green-200 rounded-lg p-4 text-sm flex items-center justify-between shadow-sm">
                <span>✓ {{ session('message') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="updateProfile" class="space-y-6">
            <!-- Profile Photo Section -->
            <div class="flex flex-col md:flex-row items-center gap-6 pb-6 border-b border-gray-100">
                <div class="relative group">
                    <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-100 flex items-center justify-center">
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                        @elseif (Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white text-3xl font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    
                    <div wire:loading wire:target="photo" class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                        <span class="text-white text-xs font-semibold animate-pulse">Mengunggah...</span>
                    </div>
                </div>

                <div class="flex-1 space-y-2 text-center md:text-left">
                    <h3 class="text-lg font-medium text-gray-800">Foto Profil</h3>
                    <p class="text-xs text-gray-500">Unggah foto baru dalam format JPG, JPEG, atau PNG. Maksimal ukuran 2MB.</p>
                    
                    <div class="flex justify-center md:justify-start">
                        <label class="cursor-pointer bg-blue-50 px-4 py-2 border border-blue-200 rounded-lg text-blue-600 hover:bg-blue-100 transition text-sm font-semibold inline-flex items-center gap-2">
                            <span>📁 Pilih Foto</span>
                            <input type="file" wire:model="photo" class="hidden" accept="image/*">
                        </label>
                    </div>
                    
                    @error('photo')
                        <p class="text-red-500 text-xs font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Lengkap</label>
                    <input 
                        type="text" 
                        wire:model="name" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-gray-700 transition"
                        placeholder="Nama Lengkap"
                    >
                    @error('name')
                        <p class="text-red-500 text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Alamat Email</label>
                    <input 
                        type="email" 
                        wire:model="email" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-gray-700 transition"
                        placeholder="Alamat Email"
                    >
                    @error('email')
                        <p class="text-red-500 text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Password Baru (Opsional)</label>
                    <input 
                        type="password" 
                        wire:model="password" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-gray-700 transition"
                        placeholder="Minimal 6 karakter"
                    >
                    @error('password')
                        <p class="text-red-500 text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Konfirmasi Password Baru</label>
                    <input 
                        type="password" 
                        wire:model="password_confirmation" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 text-gray-700 transition"
                        placeholder="Konfirmasi Password Baru"
                    >
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4">
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow-sm transition"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
