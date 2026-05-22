<div class="space-y-6">
    <!-- Form Absensi Harian -->
    <div class="rounded-xl bg-white p-6 shadow-sm border border-gray-100 max-w-xl">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">📝 Presensi Harian</h2>
        <p class="text-sm text-gray-600 mb-4">Silakan isi status kehadiran Anda untuk hari ini, <strong>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong>.</p>
        
        <form wire:submit.prevent="save" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status Kehadiran</label>
                <select wire:model="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Status --</option>
                    <option value="present">🟢 Hadir (Present)</option>
                    <option value="absent">🔴 Tidak Hadir (Absent)</option>
                    <option value="sick">🟡 Sakit (Sick)</option>
                    <option value="permit">🔵 Izin (Permit)</option>
                </select>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 text-white font-semibold hover:bg-blue-700 transition">
                    Simpan Kehadiran
                </button>
                
                @if (session('message'))
                    <span class="text-green-600 font-semibold text-sm animate-pulse">
                        ✓ {{ session('message') }}
                    </span>
                @endif
            </div>
        </form>
    </div>

    <!-- Riwayat Absensi -->
    <div class="rounded-xl bg-white p-6 shadow-sm border border-gray-100">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">🗓️ Riwayat Kehadiran Anda</h2>
        
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full text-sm border-collapse bg-white">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs uppercase font-semibold text-gray-750 border-b border-gray-200">
                        <th class="p-4">#</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($attendances as $item)
                        <tr class="hover:bg-gray-50 transition *:text-gray-900">
                            <td class="p-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="p-4 text-sm font-medium">
                                <div class="flex items-center gap-3">
                                    @if (Auth::user()->profile_photo)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shadow-sm">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <span>{{ Auth::user()->name }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}</td>
                            <td class="p-4 text-sm">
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-sm text-gray-500 bg-gray-50">
                                Belum ada riwayat kehadiran tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

