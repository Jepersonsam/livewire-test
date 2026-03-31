<div>
    @if (session()->has('success_message'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
            {{ session('success_message') }}
        </div>
    @endif

    <div class="mb-4">
        <input type="text" 
               wire:model.live.debounce.300ms="search" 
               placeholder="Cari berdasarkan nama pengguna..." 
               class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50 focus:ring-blue-300 focus:border-blue-300">
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full text-sm text-left align-middle border-collapse divide-y divide-gray-200">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase">ID</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase">Nama Lengkap</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase">Email</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase">Jabatan</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase text-center">Tgl Dibuat</th>
                    <th class="px-6 py-3 text-xs font-semibold tracking-wider text-gray-700 uppercase text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50" wire:key="user-item-{{ $user->id }}">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $user->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">{{ $user->position ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap text-center">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button wire:click="editUser({{ $user->id }})" class="px-3 py-1 text-sm text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Edit
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Tidak ada data karyawan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

    @if($isEditModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50">
            <div class="w-full max-w-md p-6 mx-auto bg-white rounded-lg shadow-xl" @click.away="$wire.closeModal()">
                
                <h2 class="mb-5 text-xl font-bold text-gray-800">Ubah Data Karyawan</h2>

                <form wire:submit.prevent="updateUser">
                    <div class="mb-4">
                        <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" id="name" wire:model="name" class="block w-full px-4 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('name') 
                            <span class="mt-1 text-xs text-red-500">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Alamat Email</label>
                        <input type="email" id="email" wire:model="email" class="block w-full px-4 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('email') 
                            <span class="mt-1 text-xs text-red-500">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    @endif
</div>
