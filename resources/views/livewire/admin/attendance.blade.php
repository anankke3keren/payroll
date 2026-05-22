<div class="p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-700">Data Kehadiran Pegawai</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 rounded p-3 text-sm">
            @foreach ($errors->all() as $error)
                <p class="text-red-500">{{ $error }}</p>
            @endforeach 
        </div>
    @endif
    
    @if (session('message'))
        <div class="text-green-500 font-bold mb-6 bg-green-50 border border-green-200 rounded p-3 text-sm flex items-center justify-between">
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Form Section -->
    <div class="bg-white rounded-lg shadow border border-gray-200 p-6 mb-8 max-w-xl">
        <h2 class="text-lg font-medium text-gray-850 mb-4">{{ $editCheck ? '✍️ Edit Data Kehadiran' : '➕ Tambah Data Kehadiran' }}</h2>
        
        <form class="space-y-4" wire:submit.prevent="{{ $editCheck ? 'update(' . $idEdit . ')' : 'store' }}">
            <!-- Karyawan / User -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Karyawan</label>
                <select wire:model='user_id' class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400 text-gray-750">
                    <option value="">--- Pilih Karyawan ---</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal</label>
                <input 
                    type="date" 
                    wire:model='date' 
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400 text-gray-700"
                >
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Status Kehadiran</label>
                <select wire:model='status' class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400 text-gray-700">
                    <option value="">--- Pilih Status ---</option>
                    <option value="present">🟢 Hadir</option>
                    <option value="absent">🔴 Tidak Hadir</option>
                    <option value="sick">🟡 Sakit</option>
                    <option value="permit">🔵 Izin</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-2 pt-2">
                @if ($editCheck == false)
                    <button 
                        type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded font-semibold transition"
                    >
                        Simpan
                    </button>
                @else
                    <button 
                        type="submit"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-5 py-2 rounded font-semibold transition"
                    >
                        Update
                    </button>
                    <button 
                        type="button"
                        wire:click='clear'
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded font-semibold transition"
                    >
                        Batal
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
        <table class="min-w-full divide-y-2 divide-gray-200">
            <thead>
                <tr class="text-left font-medium text-gray-900 bg-gray-50 border-b border-gray-200 *:font-semibold *:text-gray-950">
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Nama Karyawan</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Jam Keluar</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-xs uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($attendances as $item)
                    <tr class="hover:bg-gray-50 transition *:text-gray-900">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-3">
                                @if ($item->user && $item->user->profile_photo)
                                    <img src="{{ asset('storage/' . $item->user->profile_photo) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shadow-sm">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                                        {{ strtoupper(substr($item->user->name ?? '-', 0, 2)) }}
                                    </div>
                                @endif
                                <span>{{ $item->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->created_at ? $item->created_at->format('H:i') : '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if ($item->status == 'present')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    🟢 Hadir
                                </span>
                            @elseif ($item->status == 'absent')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    🔴 Tidak Hadir
                                </span>
                            @elseif ($item->status == 'sick')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    🟡 Sakit
                                </span>
                            @elseif ($item->status == 'permit')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    🔵 Izin
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                    {{ $item->status }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-2">
                            <button class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded text-white text-xs transition font-semibold" wire:click="edit({{ $item->id }})">
                                Edit
                            </button>
                            <button class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded text-white text-xs transition font-semibold" wire:click="destroy({{ $item->id }})">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">
                            Belum ada data kehadiran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>