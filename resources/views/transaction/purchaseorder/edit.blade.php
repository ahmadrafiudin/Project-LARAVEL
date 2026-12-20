<x-app-layout>
<style>
    /* Rapikan area atas (Show entries & Search) */
    div.dt-container .dt-layout-row {
        margin-bottom: 0.75rem !important;
        font-size: 0.875rem !important;
        color: #475569 !important;
    }

    /* Perbaiki dropdown entries agar panah tidak bertumpuk */
    div.dt-container select.dt-input {
        padding: 0.35rem 2rem 0.35rem 0.75rem !important;
        min-width: 4.5rem !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.375rem !important;
        background-color: #ffffff !important;
    }

    /* Percantik kotak Search */
    div.dt-container .dt-search input.dt-input {
        padding: 0.35rem 0.75rem !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.375rem !important;
        margin-left: 0.5rem !important;
        outline: none !important;
    }

    div.dt-container .dt-search input.dt-input:focus {
        border-color: #84f4e1 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important;
    }

    /* Efek hover & padding sel tabel */
    #tabel-produk tbody tr {
        transition: background-color 0.15s ease;
    }

    #tabel-produk tbody tr:hover {
        background-color: #84d4ea !important;
    }

    #tabel-produk tbody td {
        padding: 0.65rem 1rem !important;
        vertical-align: middle !important;
    }

    /* Percantik tombol Pagination */
    div.dt-container .dt-paging .dt-paging-button {
        padding: 0.3rem 0.7rem !important;
        margin: 0 0.15rem !important;
        border-radius: 0.375rem !important;
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #334155 !important;
    }

    div.dt-container .dt-paging .dt-paging-button.current {
        background: #1e293b !important;
        color: #ffffff !important;
        border-color: #1e293b !important;
    }

    div.dt-container .dt-paging .dt-paging-button:hover:not(.disabled):not(.current) {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    /* Percantik Footer Tabel (Grand Total) */
    #tabel-produk tfoot tr,
    #tabel-produk tfoot th {
        background-color: #f1f5f9 !important; /* Warna abu-abu lembut slate-100 */
        color: #0f172a !important;            /* Teks gelap slate-900 */
        font-weight: 700 !important;
        padding: 0.75rem 1rem !important;
        border-top: 2px solid #cbd5e1 !important;
    }
</style>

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
        <form action="{{ route('purchaseorder.update',$PurchaseOrderHd->id) }}" method="POST" class="space-y-4">     
            @csrf
            @method('PUT')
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
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">PO No *</label>
                    <input type="text" name="po_no" value="{{ old('po_no',$PurchaseOrderHd->po_no) }}" placeholder="Contoh: 2612PO000001" readonly required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('po_no') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div> 
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Description *</label>
                    <input type="text" name="description" value="{{ old('description',$PurchaseOrderHd->description) }}" placeholder="Contoh: Pembelian Barang"  required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('description') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>                                    
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Supplier *</label>
                    <select id="supplier_id" name="supplier_id" onchange="GetListOrder(this)"  required 
                        class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454]">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $id => $supplier_name)
                            <option value="{{ $id }}" {{ old('supplier_id', $PurchaseOrderHd->supplier_id) == $id ? 'selected' : '' }}>
                                {{ $supplier_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>             
            </div>            
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Purchase Detail</label>
                <table id="tabel-produk" class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">
                                <input type="checkbox" name="chkAll" id="chkAll" onclick="toggleAllAssets(this)" checked
                                    class="perm-checkbox w-3 h-3 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer"/>
                            </th>
                            <th class="py-3 px-4">Purchase No</th>
                            <th class="py-3 px-4 rounded-tl-md">Nama Produk</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Supplier</th>
                            <th class="py-3 px-4 text-right">Unit Price</th>
                            <th class="py-3 px-4 text-center">Qty</th>
                            <th class="py-3 px-4 text-right">Total Amount</th>
                            <th class="py-3 px-4 text-center rounded-tr-md">Action</th>
                        </tr>
                    </thead>
                    <tbody id="bdy_listorder" class="divide-y divide-slate-200 text-slate-700">
                        <!-- Data akan ditambahkan lewat JavaScript -->
                         @forelse ($PurchaseOrderDetail as $index => $item)
                            @php
                                $purch_id = old('details.' . $item->detail_id . '.purch_id' , $item->purch_id);
                                $purch_no = old('details.' . $item->detail_id . '.purch_no' , $item->purch_no);

                                $item_desc = old('details.' . $item->detail_id . '.item_description', $item->item_description);
                                $cat_name =  old('details.' . $item->detail_id . '.cat_id', $item->cat_name);                                
                                $cat_id =  old('details.' . $item->detail_id . '.cat_id', $item->cat_id);                                
                                $supplier_name =  old('details.' . $item->detail_id . '.supplier_id', $item->supplier_name);
                                $supplier_id =  old('details.' . $item->detail_id . '.supplier_id', $item->supplier_id);

                                $ItemPrice = old('details.' . $item->detail_id . '.item_price' , $item->item_price );
                                $qty = old('details.' .  $item->detail_id . '.qty' , $item->qty);
                                $itemamount = old('details.' . $item->detail_id . '.item_amount' , $item->item_amount );
                            @endphp
                            <tr class="border-b border-slate-200 hover:bg-slate-50 text-sm">
                                <td class="py-3 px-4">
                                    <input type="checkbox" name="details[{{$item->detail_id}}][is_checked]"  
                                           id="chk_{{$item->detail_id}}"  
                                           {{ !empty($item->detail_id) ? 'checked' : '' }}
                                        class="perm-checkbox w-3 h-3 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer" />
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-700">{{$purch_no}}</span>
                                    <input type="hidden" name="details[{{$item->detail_id}}][purch_id]" value="{{$purch_id}}" />
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-700">{{$item_desc}}</span>
                                    <input type="hidden" name="details[{{$item->detail_id}}][item_description]" value="{{$item_desc}}" />
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-700">{{$cat_name}}</span>
                                    <input type="hidden" name="details[{{$item->detail_id}}][cat_id]" value="{{$cat_id}}" />                                        
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-700">{{$supplier_name}}</span>
                                    <input type="hidden" name="details[{{$item->detail_id}}][supplier_id]" value="{{$supplier_id}}" />                                                                                
                                </td>
                                <td class="py-3 px-4 text-right" >
                                    <input type="text" inputmode="numeric"  value="{{ is_numeric($ItemPrice) ? number_format((float) $ItemPrice, 0, ',', '.') : '' }}"    
                                            class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />
                                    <input type="hidden" name="details[{{$item->detail_id}}][item_price]" class="input-harga" value="{{$ItemPrice}}" />                                        
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <input type="text" inputmode="numeric" name="details[{{$item->detail_id}}][qty]"  value="{{$qty}}"  class="w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />                                        
                                </td>
                                <td class="py-3 px-4 text-right" >
                                    <input type="text" inputmode="numeric"  value="{{ is_numeric($itemamount) ? number_format((float) $itemamount, 0, ',', '.') : '' }}"    
                                            class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />
                                    <input type="hidden" name="details[{{$item->detail_id}}][item_amount]" class="input-total" value="{{$itemamount}}" />                                                                                
                                </td>
                                <td class="py-3 px-4">
                                    <button type="button" id="btDel" class="btn-hapus px-2.5 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>
                                </td>
                            </tr>
                         @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-500 text-sm">
                                    Belum ada data menu yang tercatat.
                                </td>
                            </tr>
                         @endforelse
                    </tbody>
                    <tfoot>
                        @php
                            $total_amount = old('total_amount' , $PurchaseOrderHd->total_amount);
                        @endphp
                        <tr class="bg-slate-800 text-white text-xs uppercase tracking-wider">
                            <th colspan="7" class="py-3 px-4 text-right">Grand Total</th>
                            <th  class="font-semibold text-slate-700 text-right">
                                <span id="totalAmount">{{ is_numeric($total_amount) ? number_format((float) $total_amount, 0, ',', '.') : '' }}</span>
                                <!-- Atribut name="total_amount" wajib ada agar dibaca Controller -->
                                <input type="hidden" name="total_amount" id="inputGrandTotal" value="{{ $total_amount }}" />
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table> 
            </div>

            <div class="pt-3 flex items-center space-x-3 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 bg-[#031026] hover:bg-[#0a2963] text-yellow-400 text-xs font-bold uppercase tracking-wider rounded-lg shadow transition">
                    Simpan Data Menu
                </button>
                <a href="{{ route('purchaserequest.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold uppercase rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>


    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let rowIndex = 0;
        
            // 1. Inisialisasi DataTable
            // let table = $('#tabel-produk').DataTable({
            //     // Opsi tambahan jika diperlukan
            //     columnDefs: [
            //         { orderable: false, targets: 6 } // Matikan sorting di kolom Action
            //     ]
            // });

            window.hitungGrandTotal = function() {
                let grandTotal = 0;
                // // let table = $('#tabel-produk').DataTable();

                // // // Gunakan table.rows().nodes() agar semua baris tetap terhitung meski berbeda halaman pagination
                // // table.rows().nodes().each(function(rowNode) {
                // //     let val = parseFloat($(rowNode).find('.input-total').val()) || 0;
                // //     grandTotal += val;
                // // });

                $('#bdy_listorder tr').each(function() {
                    let isChecked = $(this).find('.perm-checkbox').is(':checked');

                    if (isChecked) {
                        // Ambil nilai dari .input-total JIKA ADA, jika tidak ada ambil teks dari kolom ke-8 (index 7)
                        let inputVal = $(this).find('.input-total').val();
                        let val = 0;

                        if (inputVal !== undefined && inputVal !== '') {
                            val = parseFloat(inputVal) || 0;
                        } else {
                            // Ambil teks dari kolom TOTAL AMOUNT (kolom indeks ke-7), lalu hapus titik pemisah ribuan
                            let textAmount = $(this).find('td').eq(7).text().replace(/\./g, '').replace(/,/g, '.').trim();
                            val = parseFloat(textAmount) || 0;
                        }

                        grandTotal += val;
                    }
                });

                let formattedGrandTotal = new Intl.NumberFormat('id-ID').format(grandTotal);
                $('#totalAmount').text(formattedGrandTotal);
                $('#inputGrandTotal').val(grandTotal); // <-- Wajib ada
            }


            $('#tabel-produk tbody').on('change','input.perm-checkbox',function(){
                let isChecked = $(this).is(':checked'); // langsung cek dari $(this)
                if(!isChecked){
                    $("#chkAll").prop("checked", false);
                }

                hitungGrandTotal(); 
            });

            // 3. Hitung ulang Total Amount otomatis saat Unit Price atau Qty diketik/diubah
            $('#tabel-produk tbody').on('input', '.input-harga-display', function() {

                let row   = $(this).closest('tr');

                let rawHarga = row.find('.input-harga-display').val().replace(/[^0-9]/g, '');
                let harga = parseInt(rawHarga) || 0;
                let qty   = parseInt(row.find('.input-qty').val()) || 0;
                let total = harga * qty;
                
                let formatter = new Intl.NumberFormat('id-ID');

            // Update tampilan format titik ribuan & simpan angka murni ke input hidden
                row.find('.input-harga-display').val(formatter.format(harga));
                row.find('.input-harga').val(harga);

                // Update tampilan label & nilai hidden input
                row.find('.label-total').text(formatter.format(total));
                row.find('.input-total').val(total);

                hitungGrandTotal(); 
            });

            // 3. Event listener untuk tombol Hapus pada kolom Action
            $('#tabel-produk tbody').on('click', '.btn-hapus', function() {
                let table = $('#tabel-produk').DataTable();

                table
                    .row($(this).parents('tr'))
                    .remove()
                    .draw(false);

                    hitungGrandTotal(); 
            });

            window.GetListOrder = function(){
                const tbody = document.getElementById("bdy_listorder");
                let supplier_selected = document.getElementById("supplier_id").value;

                $('#totalAmount').text(0);
                $('#inputGrandTotal').val(0); 
                $('#chkAll').prop('checked', false);

                if(!supplier_selected){
                    tbody.innerHTML = "";
                    return
                }
                tbody.innerHTML = `<tr>
                                    <td colspan="9" class="py-4 px-4 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>`;

                fetch(`/get-purchaseorder/${encodeURIComponent(supplier_selected)}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === 'success') {
                            if (!result.data || result.data.length === 0) {
                                    tbody.innerHTML = `
                                        <tr>
                                            <td colspan="9" class="py-4 px-4 text-center text-sm text-slate-500">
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
                                            <input type="checkbox" id="chk_${item.detail_id}" 
                                                name="details[${item.detail_id}][is_checked]"
                                                value="${item.detail_id}"  
                                                class="perm-checkbox w-3 h-3 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer" />
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-medium text-slate-700">${item.purch_no}</span>
                                            <input type="hidden" name="details[${item.detail_id}][purch_id]" value="${item.purch_id}" />
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-medium text-slate-700">${item.item_description}</span>
                                            <input type="hidden" name="details[${item.detail_id}][item_description]" value="${item.item_description}" />
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-medium text-slate-700">${item.cat_name}</span>
                                            <input type="hidden" name="details[${item.detail_id}][cat_id]" value="${item.cat_id}" />                                        
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-medium text-slate-700">${item.supplier_name}</span>
                                            <input type="hidden" name="details[${item.detail_id}][supplier_id]" value="${item.supplier_id}" />                                                                                
                                        </td>
                                        <td class="py-3 px-4 text-right" >
                                            <input type="text" inputmode="numeric"  value="${formatAngka(item.item_price)}"    class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />
                                            <input type="hidden" name="details[${item.detail_id}][item_price]" class="input-harga" value="${item.item_price}" />                                        
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <input type="text" inputmode="numeric" name="details[${item.detail_id}][qty]"  value="${item.qty}"  class=" w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />                                        
                                        </td>
                                        <td class="py-3 px-4 text-right" >
                                            <input type="text" inputmode="numeric"  value="${formatAngka(item.total_amount)}"    
                                                    class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />
                                            <input type="hidden" name="details[${item.detail_id}][item_amount]" class="input-total" value="${item.total_amount}" />                                                                                
                                        </td>
                                        <td class="py-3 px-4">
                                            <button type="button" id="btDel" class="btn-hapus px-2.5 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>
                                        </td>
                                    </tr>`;
                            });
                            tbody.innerHTML = rows;
                        } else {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="9" class="py-4 px-4 text-center text-sm text-red-500">
                                        ${result.message || 'Gagal memuat data.'}
                                    </td>
                                </tr>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="9" class="py-4 px-4 text-center text-sm text-red-500">
                                    Terjadi kesalahan koneksi ke server.
                                </td>
                            </tr>`;
                    });

            }

            window.toggleAllAssets = function(source) {
                const checkboxes = document.querySelectorAll("#bdy_listorder input[type='checkbox']");
                checkboxes.forEach(cb => {
                    cb.checked = source.checked;
                    cb.dispatchEvent(new Event('change'));
                });
                hitungGrandTotal();
            }

         });
    </script>
</x-app-layout>
