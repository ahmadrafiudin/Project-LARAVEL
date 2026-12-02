<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-[#031026] flex items-center">
            <span class="w-2 h-6 bg-yellow-400 mr-3 rounded-sm"></span>
            Tambah Data Menu Baru
        </h2>
        <a href="{{ route('userprofile.index') }}" class="text-xs font-bold text-[#082454] hover:underline">
            ← Kembali ke Daftar
        </a>
    </x-slot>

    <div class="max-w-3xl bg-white p-6 rounded-xl shadow-sm border-t-4 border-yellow-400">
        <form action="{{ route('userprofile.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kode User</label>
                    <input type="text" name="user_code" value="{{ old('user_code') }}" placeholder="Contoh: 2612USR000001" disabled
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('user_code') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama User *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Rafiudin" required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email *</label>
                    <input type="text" name="email" value="{{ old('email') }}" placeholder="Contoh: rafi@gmail.com" required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase text-slate-600 mb-1">Password *</label>
                    <input id="password" type="password" name="password" placeholder="Contoh: P@ssw0rd" required
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('password') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>  
            
            </div>
            
            <!-- Ubah max-w-lg sesuai kebutuhan (misal: max-w-md, max-w-lg, atau max-w-xl) -->
            <div class="w-full max-w-lg overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#031026] text-yellow-400 text-xs uppercase tracking-wider">
                            <th class="py-2 px-2.5 w-1 whitespace-nowrap text-center">No</th>
                            <th class="py-2 px-2.5 w-1 whitespace-nowrap text-center">
                                <input type="checkbox" id="checkAll" 
                                    class="w-4 h-4 text-amber-500 rounded border-slate-300 focus:ring-amber-500 cursor-pointer" 
                                    title="Pilih Semua">
                            </th>
                            <th class="py-2.5 px-3">Group Menu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm bg-white">
                        @forelse ($GroupMenu as $index => $item)
                            <tr class="hover:bg-blue-50/50 transition-colors">
                                <td class="py-2.5 px-3 text-center text-slate-500">
                                    {{ $loop->iteration }}
                                    <input type="hidden" name="details[{{ $index }}]" value="{{ $item->id }}">
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <input type="checkbox" 
                                        name="selected_menus[]" 
                                        value="{{ $item->id }}"
                                        class="row-check w-4 h-4 text-amber-500 rounded border-slate-300 focus:ring-amber-500 cursor-pointer"
                                        title="Pilih group menu {{ $item->gm_name }}">
                                </td>
                                <td class="py-2.5 px-3 font-medium text-slate-800">
                                    {{ $item->gm_name }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-500 text-sm">
                                    Belum ada data group menu yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-3 flex items-center space-x-3 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 bg-[#031026] hover:bg-[#0a2963] text-yellow-400 text-xs font-bold uppercase tracking-wider rounded-lg shadow transition">
                    Simpan Data Menu
                </button>
                <a href="{{ route('userprofile.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold uppercase rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAll');
        const rowChecks = document.querySelectorAll('.row-check');

        if (checkAll) {
            // 1. Saat checkbox "checkAll" di header diklik
            checkAll.addEventListener('change', function () {
                rowChecks.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // 2. Sinkronisasi otomatis jika salah satu baris dicentang/dihapus manual
            rowChecks.forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    const totalChecked = document.querySelectorAll('.row-check:checked').length;
                    checkAll.checked = (totalChecked === rowChecks.length && rowChecks.length > 0);
                });
            });
        }
    });
</script>    


</x-app-layout>
