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
                    <select id="kategori_id" name="kategori" required  
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $id => $cat_name)
                            <option value="{{ $id }}" {{ old('kategori_id') == $id ? 'selected' : '' }}>
                                {{ $cat_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>   
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kategori *</label>
                    <select id="supplier_id" name="supplier" required 
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454]">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $id => $supplier_name)
                            <option value="{{ $id }}" {{ old('supplier_id') == $id ? 'selected' : '' }}>
                                {{ $supplier_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>             
            </div>
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Asset Selected</label>
                <table id="tbl_listAsset" class="w-full text-left border-collapse" >
                    <thead>
                        <tr class="bg-[#031026] text-yellow-400 text-xs uppercase tracking-wider">
                            <td class="py-3 px-4">
                                <input type="checkbox" id="chkAll"  onclick="toggleAllAssets(this)"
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
                <button id="btAddList" type="button" onclick="AddRowList()"
                        class="px-4 py-2 bg-[#15803d] hover:bg-[#166534] text-yellow-400 text-xs font-bold tracking-wider rounded-lg shadow transition">
                    Add List
                </button>
            </div>
            <hr/>
            <br/>
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Purchase Detail</label>
                <table id="tabel-produk" class="w-full text-sm text-left border">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Total Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data akan ditambahkan lewat JavaScript -->
                    </tbody>
                </table>

                <!-- <table class="w-full text-left border-collapse" id="menu-permission-table">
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
                </table> -->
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

        // $(document).ready(function() {
            const existingCodes = new Set();

            // 1. Inisialisasi DataTable
            let table = $('#tabel-produk').DataTable({
                // Opsi tambahan jika diperlukan
                columnDefs: [
                    { orderable: false, targets: 6 } // Matikan sorting di kolom Action
                ]
            });

            // 2. Fungsi untuk menambah satu baris baru
            // window.tambahBarisProduk = function(data) {
            function tambahBarisProduk (data) {
                // Hitung total otomatis jika belum dihitung
                let totalAmount = data.unitPrice * data.qty;
                // Format angka ke Rupiah (opsional, agar tampilan rapi)
                let formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(angka);

                let kategoriId   = $('#kategori_id').val();
                let kategoriNama = $('#kategori_id option:selected').text().trim();
                
                let supplierId   = $('#supplier_id').val();
                let supplierNama = $('#supplier_id option:selected').text().trim();

                // Tambahkan baris ke DataTable
                table.row.add([
                    '<input type="text" name="product_name" class="w-full px-2 py-1 border border-slate-300 rounded text-sm" required /> ',
                    '<span>${kategoriNama}</span><input type="hidden" name="category_id" value="${kategoriId}" /> ',
                    '<span>${supplierNama}</span><input type="hidden" name="supplier_id" value="${supplierId}" /> ',
                    '<input type="number" name="unit_price" value="0" min="0" class="w-20 px-2 py-1 border border-slate-300 rounded text-sm text-right" required />',
                    '<input type="number" name="qty" value="1" min="1" class="w-20 px-2 py-1 border border-slate-300 rounded text-sm text-center" required />',
                    '<span class="label-total font-semibold text-slate-700">0</span><input type="hidden" name="total_amount" class="input-total" value="0">',
                    `<button type="button" class="btn-hapus px-2.5 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>`
                ]).draw(false); // draw(false) agar posisi halaman (pagination) tidak ter-reset
            };

            // 3. Hitung ulang Total Amount otomatis saat Unit Price atau Qty diketik/diubah
            $('#tabel-produk tbody').on('input', '.input-harga, .input-qty', function() {
                let row   = $(this).closest('tr');
                let harga = parseFloat(row.find('.input-harga').val()) || 0;
                let qty   = parseInt(row.find('.input-qty').val()) || 0;
                let total = harga * qty;

                // Update tampilan label & nilai hidden input
                row.find('.label-total').text(formatAngka(total));
                row.find('.input-total').val(total);
            });

            // 3. Event listener untuk tombol Hapus pada kolom Action
            $('#tabel-produk tbody').on('click', '.btn-hapus', function() {
                table
                    .row($(this).parents('tr'))
                    .remove()
                    .draw(false);
            });

            async function toggleAllAssets(source) {
                const checkboxes = document.querySelectorAll("#bdy_listasset input[type='checkbox']");
                checkboxes.forEach(cb => {
                    cb.checked = source.checked;
                });
            }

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
                                                <input type="checkbox" id="chk_${item.id}" value="${item.id}"  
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

            async function AddList()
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
                // const existingCodes = new Set();
                finalTbody.querySelectorAll("tr").forEach(row => {
                    const codeCell = row.cells[0];
                    if (codeCell) {
                        existingCodes.add(codeCell.textContent.trim().toUpperCase());
                    }
                });

                let addedCount = 0;
                let checkedCount = 0; // <-- BARIS INI WAJIB ADA DI SINI
                
                rows.forEach(row => {
                    // alert('Cek lagi');
                    const cells = row.querySelectorAll("td");
                    if (cells.length < 4) return;

                    const checkbox = cells[0].querySelector("input[type='checkbox']");
                    if (checkbox && !checkbox.checked) {
                        return;
                    }
                    checkedCount++; 

                    const item_id = checkbox.value; 
                    const itemCode = cells[1].textContent.trim().toUpperCase();
                    const item_description = cells[2].textContent.trim();
                    // const qty = cells[2].textContent.trim();
                    const item_price = cells[3].textContent.trim();
                    const totalAmount = cells[3].textContent.trim();

                    console.log('itemcode : ' + itemCode);

                    // Lewati jika item_code sudah ada di tabel final
                    if (existingCodes.has(itemCode)) {
                        alert('Gagal menambahkan! Kode aset berikut sudah ada di dalam list')
                        return;
                    }

                    // Bersihkan format angka (jika ada titik/koma/Rp) untuk perhitungan
                    const numericPrice = parseFloat(item_price.replace(/[^0-9.-]+/g, "")) || 0;
                    const rowNumber = finalTbody.querySelectorAll("tr").length + 1;

                    // Buat baris baru untuk tabel final
                    const newRow = document.createElement("tr");
                    newRow.className = "border-b border-slate-200 hover:bg-slate-50 text-sm";
                    newRow.innerHTML = `
                        <td class="py-3 px-4 row-number">${rowNumber}
                            <input type="hidden" name="details[${rowNumber}]" value="${item_id}">
                        </td>
                        <td class="py-3 px-4">${itemCode}</td>
                        <td class="py-3 px-4">${item_description}</td>
                        <td class="py-3 px-4">
                            <input type="number" value="1" min="1" 
                                data-price="${numericPrice}" id="qty_${item_id}"
                                oninput="updateRowAmount(this)"
                                class="w-20 px-2 py-1 border border-slate-300 rounded text-center focus:outline-none focus:border-blue-500" />
                        </td>
                        <td class="py-3 px-4">${item_price}</td>
                        <td class="py-3 px-4 font-semibold row-amount">${totalAmount}</td>
                        <td class="py-3 px-4 text-center">
                            <button type="button" onclick="removeFinalRow(this)" 
                                class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                Hapus
                            </button>
                        </td>
                    `;

                    finalTbody.appendChild(newRow);
                    existingCodes.add(itemCode);
                    addedCount++;
                });

                if (checkedCount === 0) {
                    alert("Silakan centang minimal satu item terlebih dahulu!");
                } else if (addedCount === 0) {
                    alert("Semua item yang dipilih sudah ada di tabel final.");
                } 
                
                // 1. Kosongkan isi tabel sumber
                sourceTbody.innerHTML = "";

                // 2. Hilangkan centang pada checkbox header (#chkAll) jika ada
                const chkAll = document.getElementById("chkAll");
                if (chkAll) {
                    chkAll.checked = false;
                }

                // 3. Reset dropdown kategori ke pilihan pertama (sesuaikan ID-nya)
                const categoryDropdown = document.getElementById("kategori_id");
                if (categoryDropdown) {
                    categoryDropdown.selectedIndex = 0; // Atau categoryDropdown.value = "";
                }
            

            }
        
            async function AddRowList(){
                let itemBaru = {
                    namaProduk: $('#produk_nama').val(), // atau teks dari <select>
                    kategori: $('#kategori_id option:selected').text().trim(),
                    supplier: $('#supplier_nama').val(),
                    unitPrice: parseFloat($('#unit_price').val()) || 0,
                    qty: parseInt($('#qty').val()) || 1
                };

                tambahBarisProduk(itemBaru);
            }

            function updateRowAmount(inputElement) {
                const row = inputElement.closest("tr");
                if (!row) return;

                // 1. Ambil nilai Qty (jika kosong atau minus, anggap 0)
                let qty = parseFloat(inputElement.value);
                if (isNaN(qty) || qty < 0) {
                    qty = 0;
                }

                const priceText = row.cells[4].textContent.trim();
                const unitPrice = parseInt(priceText.replace(/\D/g, ""), 10) || 0;
                console.log('cek 2 : ', unitPrice);

                // 3. Rumus: Amount = Qty * Unit Price
                const amount = qty * unitPrice;

                // 4. Tampilkan hasil ke kolom Amount (kolom ke-6 / kelas .row-amount)
                const amountCell = row.querySelector(".row-amount") || row.cells[5];
                if (amountCell) {
                    // Format ke pemisah ribuan Indonesia (contoh: 1.500.000)
                    amountCell.textContent = amount.toLocaleString("id-ID");
                }
            }

            function removeFinalRow(buttonElement) {
            // 1. Cari elemen baris (tr) dari tombol yang diklik
            const row = buttonElement.closest("tr");
            if (!row) return;

            const itemCode = row.cells[1] ? row.cells[1].textContent.trim().toUpperCase() : "";
            if (itemCode) {
                existingCodes.delete(itemCode);
            }

            // 2. Simpan referensi ke tbody sebelum baris dihapus
            const tbody = row.parentElement;

            // 3. Hapus baris tersebut dari tabel
            row.remove();

            // 4. Urutkan kembali nomor pada kolom pertama (No)
            if (tbody) {
                const remainingRows = tbody.querySelectorAll("tr");
                remainingRows.forEach((tr, index) => {
                    if (tr.cells[0]) {
                        tr.cells[0].textContent = index + 1;
                    }
                });
            }
        }

        //  });
    </script>
</x-app-layout>
