<div class="p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-700">Halaman Pengguna</h1>
    <form class="max-w-lg space-y-4" wire:submit.prevent='store'>
        <!-- User -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Name</label>
           <input type="text" wire:model='name' placeholder="Masukkan nama" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400">
        </div>

        <!-- Position -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
           <input type="email" wire:model='email' placeholder="Masukkan email" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400">
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Password</label>
            <input 
               wire:model='password'
                type="password" 
                placeholder="Masukkan password"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400"
            >
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-1">Role</label>
            <select wire:model='role' class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400">
                <option value="">--- Pilih role ---</option>
                    <option value="admin">
                        Admin
                    </option>
                    <option value="user">
                        User
                    </option>
            </select>
        </div>
        <!-- User -->
        <br>
        <!-- Button -->
        <div>
            @if ($editCheck == false)
            <button 
                type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded"
            >
                Simpan
            </button>
            @endif
        </div>
        <br>
    </form>
      @if ($editCheck == true)
            <button 
               wire:click='update({{ $idEdit }})'
                class="bg-purple-500 hover:bg-purple-600 text-white px-5 py-2 rounded"
            >
                Update
            </button>
            @endif
            
            <div class="mb-6">
                <input type="text" class="w-full md:w-80 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Cari user..." wire:model.live='keyword'>
            </div>

    <table class="min-w-full divide-y-2 divide-gray-200">
    <thead class="ltr:text-left rtl:text-right">
      <tr class="*:font-medium *:text-gray-900">
        <th class="px-3 py-2 whitespace-nowrap">#</th>
        <th class="px-3 py-2 whitespace-nowrap">Username</th>
        <th class="px-3 py-2 whitespace-nowrap">Email</th>
        <th class="px-3 py-2 whitespace-nowrap">Password</th>
        <th class="px-3 py-2 whitespace-nowrap">Role</th>
        <th class="px-3 py-2 whitespace-nowrap">Admin</th>
        <th class="px-3 py-2 whitespace-nowrap">Action</th>
      </tr>
    </thead>

    <tbody class="divide-y divide-gray-200">
        @foreach ($users as $item)
      <tr class="*:text-gray-900 *:first:font-medium">
        <td class="px-3 py-2 whitespace-nowrap">{{ $loop->iteration }}</td>
        <td class="px-3 py-2 whitespace-nowrap">
          <div class="flex items-center gap-3">
              @if ($item->profile_photo)
                  <img src="{{ asset('storage/' . $item->profile_photo) }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shadow-sm">
              @else
                  <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                      {{ strtoupper(substr($item->name, 0, 2)) }}
                  </div>
              @endif
              <span>{{ $item->name }}</span>
          </div>
        </td>
        <td class="px-3 py-2 whitespace-nowrap">{{  $item->email }}</td>
        <td class="px-3 py-2 whitespace-nowrap">••••••••</td>
        <td class="px-3 py-2 whitespace-nowrap">{{  $item->role }}</td>
        <td class="px-3 py-2 whitespace-nowrap">
            @if ($item->admin)
                {{ $item->admin->name }}
            @else
                -
            @endif
        </td>
        <td class="px-3 py-2 whitespace-nowrap">
          <div class="flex gap-2">
              <button class="bg-red-500 hover:bg-red-600 px-3 py-1.5 text-white text-sm rounded transition-colors" wire:click='destroy({{ $item->id }})'>Hapus</button>
              @if ($editCheck == false)   
              <button wire:click='edit({{ $item->id }})' class="bg-blue-500 hover:bg-blue-600 px-3 py-1.5 text-white text-sm rounded transition-colors">Edit</button>
              @endif
              @if ($editCheck == true)
                  <button class="bg-gray-500 hover:bg-gray-600 px-3 py-1.5 text-white text-sm rounded transition-colors" wire:click='clear()'>
                    Batal
                  </button>
              @endif
          </div>
        </td>
      </tr>
       @endforeach
    </tbody>
  </table>
</div>