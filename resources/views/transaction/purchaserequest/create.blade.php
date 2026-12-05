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

    <div class="w-full bg-white p-6 rounded-xl shadow-sm border-t-4 border-yellow-400">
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
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Purchase No *</label>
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
                <!-- <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Total Amount *</label>
                    <input type="text" name="total_amount" value="{{ old('total_amount') }}" placeholder="Contoh: Pembelian Barang"  required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('total_amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>     -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kategori *</label>
                    <select id="kategori_id" name="kategori" required onchange="GetAsset()"
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>                
            </div>
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Asset Selected</label>
                <table id="tbl_listAsset" class="w-full text-left border-collapse" >
                    <thead>
                        <tr class="bg-[#031026] text-yellow-400 text-xs uppercase tracking-wider">
                            <td class="py-3 px-4">
                                <input type="checkbox" id="chkAll"  
                                    class="perm-checkbox w-3 h-3 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer" />
                            </td>
                            <td class="py-3 px-4">Item Code</td>
                            <td class="py-3 px-4">Item Name</td>
                            <td class="py-3 px-4">Unit Price</td>
                        </tr>
                    </th>
                    <tbody id="bdy_listasset" class="divide-y divide-slate-200 text-sm">
                    </tbody>
                </table>
            </div>
            <div class="pt-3 flex items-center space-x-3 border-t border-slate-100">
                <button id="btAddList" type="button" onclick="AddList()"
                        class="px-4 py-2 bg-[#15803d] hover:bg-[#166534] text-yellow-400 text-xs font-bold tracking-wider rounded-lg shadow transition">
                    Add List
                </button>
            </div>
            <hr/>
            <br/>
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
                    <tbody id="bdy_finalAsset" class="divide-y divide-slate-200 text-sm">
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


    <script>
        async function GetAsset()
        {
            var CatSelected = document.getElementById("kategori_id").value;
            // alert('Kategori terpilih : '+CatSelected);
            const tbody = document.getElementById("bdy_listasset");

            if (!CatSelected) {
                tbody.innerHTML = "";
                return;
            }

            // Tampilkan status loading
            tbody.innerHTML = `<tr>
                                    <td colspan="5" class="py-4 px-4 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>`;

            fetch(`/get-asset/${encodeURIComponent(CatSelected)}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === 'success') {
                            if (!result.data || result.data.length === 0) {
                                    tbody.innerHTML = `
                                        <tr>
                                            <td colspan="5" class="py-4 px-4 text-center text-sm text-slate-500">
                                                Tidak ada data aset untuk kategori ini.
                                            </td>
                                        </tr>`;
                                return;
                            }
                            const formatAngka = (angka) => new Intl.NumberFormat('id-ID').format(angka ?? 0);

                            let rows = "";
                            result.data.forEach(item => {
                                rows += `
                                    <tr class="border-b border-slate-200 hover:bg-slate-50 text-sm">
                                        <td class="py-3 px-4">
                                            <input type="checkbox" id="chk_${item.id}"  
                                                class="perm-checkbox w-3 h-3 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer" />
                                        </td>
                                        <td class="py-3 px-4">${item.kode_aset}</td>
                                        <td class="py-3 px-4">${item.nama_aset}</td>
                                        <td class="py-3 px-4">${formatAngka(item.harga)}</td>
                                    </tr>`;
                            });
                            tbody.innerHTML = rows;
                        } else {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="5" class="py-4 px-4 text-center text-sm text-red-500">
                                        ${result.message || 'Gagal memuat data.'}
                                    </td>
                                </tr>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="5" class="py-4 px-4 text-center text-sm text-red-500">
                                    Terjadi kesalahan koneksi ke server.
                                </td>
                            </tr>`;
                    });
        }

        function AddList()
        {
            
            const sourceTbody = document.getElementById("bdy_listasset");
            const finalTbody = document.getElementById("bdy_finalAsset");
            const rows = sourceTbody.querySelectorAll("tr");

            // Cek apakah tabel sumber kosong atau hanya berisi pesan loading/kosong (colspan)
            if (rows.length === 0 || rows[0].querySelector("td[colspan]")) {
                alert("Tidak ada data aset di tabel sumber untuk ditambahkan!");
                return;
            }

            // Kumpulkan Item Code yang sudah ada di tabel final agar tidak ganda
            const existingCodes = new Set();
            finalTbody.querySelectorAll("tr").forEach(row => {
                const codeCell = row.cells[0];
                if (codeCell) {
                    existingCodes.add(codeCell.textContent.trim());
                }
            });

            let addedCount = 0;

            rows.forEach(row => {
                // alert('Cek lagi');
                const cells = row.querySelectorAll("td");
                if (cells.length < 5) return;

                const itemCode = cells[0].textContent.trim();
                const itemName = cells[1].textContent.trim();
                const qty = cells[2].textContent.trim();
                const unitPrice = cells[3].textContent.trim();
                const totalAmount = cells[4].textContent.trim();

                console.log('itemcode' + itemCode);

                // Lewati jika item_code sudah ada di tabel final
                if (existingCodes.has(itemCode)) {
                    return;
                }

                // Buat baris baru untuk tabel final
                const newRow = document.createElement("tr");
                newRow.className = "border-b border-slate-200 hover:bg-slate-50 text-sm";
                newRow.innerHTML = `
                    <td class="py-3 px-4">${itemCode}</td>
                    <td class="py-3 px-4">${itemName}</td>
                    <td class="py-3 px-4">${qty}</td>
                    <td class="py-3 px-4">${unitPrice}</td>
                    <td class="py-3 px-4 font-semibold">${totalAmount}</td>
                    <td class="py-3 px-4 text-center">
                        <button type="button" onclick="this.closest('tr').remove()" 
                            class="text-red-600 hover:text-red-800 text-xs font-semibold">
                            Hapus
                        </button>
                    </td>
                `;

                finalTbody.appendChild(newRow);
                existingCodes.add(itemCode);
                addedCount++;
            });

            if (addedCount === 0) {
                alert("Semua item dari daftar tersebut sudah ada di tabel final.");
            }

        }
    </script>
</x-app-layout>
