<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-[#031026] flex items-center">
            <span class="w-2 h-6 bg-yellow-400 mr-3 rounded-sm"></span>
            Tambah Data Group Menu Baru
        </h2>
        <a href="{{ route('purchaserequest.index') }}" class="text-xs font-bold text-[#082454] hover:underline">
            ← Kembali ke Daftar
        </a>
    </x-slot>

    <div class="max-w-3xl bg-white p-6 rounded-xl shadow-sm border-t-4 border-yellow-400">
        <form action="{{ route('purchaserequest.store') }}" method="POST" class="space-y-4">
            @csrf
            {{-- Tampilkan semua error validasi atau pesan catch dari Controller --}}
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg border border-red-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg border border-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Description *</label>
                    <input type="text" name="purch_no" value="{{ old('purch_no') }}" placeholder="Contoh: 2612PUR000001" disabled required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('purch_no') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div> 
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Description *</label>
                    <input type="text" name="description" value="{{ old('description') }}" placeholder="Contoh: Pembelian Barang"  required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('description') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>  
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Description *</label>
                    <input type="text" name="total_amount" value="{{ old('total_amount') }}" placeholder="Contoh: Pembelian Barang"  required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('total_amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>    
            </div>
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Purchase Detail</label>
                <table class="w-full text-left border-collapse" id="menu-permission-table">
                    <thead>
                        <tr class="bg-[#031026] text-yellow-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Item Code</th>
                            <th class="py-3 px-4">Item Name</th>
                            <th class="py-3 px-4">Qty</th>                        
                            <th class="py-3 px-4">Unit Price</th>
                            <th class="py-3 px-4">Amount</th>                        
                            <th class="py-3 px-4">Delete</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($purchasedetails as $index => $item)
                            <tr class="hover:bg-blue-50/50 transition menu-row"
                                data-menu-id="{{ strtolower(trim($item->menu_name)) }}" 
                                data-parent-id="{{ strtolower(trim($item->parent_menu ?? '')) }}">

                                <td class="py-3 px-4 text-slate-500">
                                    {{-- $menus->firstItem() + $index --}}
                                    {{ $loop->iteration }}
                                    <input type="hidden" name="details[{{ $index }}][menu_id]" value="{{ $item->id }}">
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" 
                                        class="row-check-all w-4 h-4 text-amber-500 rounded border-slate-300 focus:ring-amber-500 cursor-pointer"
                                        title="Pilih semua akses untuk menu ini dan sub-menunya">
                                </td>
                                <td class="py-3 px-4 font-medium text-slate-800">{{ $item->menu_code }}</td>
                                <td class="py-3 px-4 font-medium text-slate-800">{{ $item->menu_name }}</td>
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" 
                                        name="details[{{ $index }}][is_create]" 
                                        value="1" 
                                        {{ $item->is_create ? 'checked' : '' }}
                                        class="perm-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" 
                                        name="details[{{ $index }}][is_read]" 
                                        value="1" 
                                        {{ $item->is_read ? 'checked' : '' }}
                                        class="perm-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" 
                                        name="details[{{ $index }}][is_update]" 
                                        value="1" 
                                        {{ $item->is_update ? 'checked' : '' }}
                                        class="perm-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <input type="checkbox" 
                                        name="details[{{ $index }}][is_delete]" 
                                        value="1" 
                                        {{ $item->is_delete ? 'checked' : '' }}
                                        class="perm-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500 text-sm">
                                    Belum ada data aset yang tercatat.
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
                <a href="{{ route('groupmenu.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold uppercase rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>


</x-app-layout>
