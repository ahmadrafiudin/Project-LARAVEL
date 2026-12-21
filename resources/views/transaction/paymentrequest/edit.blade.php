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
            Update Data Payment Request 
        </h2>
        <a href="{{ route('paymentrequest.index') }}" class="text-xs font-bold text-[#082454] hover:underline">
            ← Kembali ke Daftar
        </a>
    </x-slot>

    <div class="w-full bg-white p-6 rounded-xl shadow-sm border-t-4 border-yellow-400">
        <form action="{{ route('paymentrequest.update',$PaymentRequestHD->id) }}" method="POST" class="space-y-4">            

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
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">PR No *</label>
                    <input type="text" name="pr_no" value="{{ old('pr_no', $PaymentRequestHD->pr_no) }}" placeholder="Contoh: 2612PR000001" readonly required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('pr_no') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div> 
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Description *</label>
                    <input type="text" name="description" value="{{ old('description', $PaymentRequestHD->description) }}" placeholder="Contoh: Pembelian Barang"  required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('description') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>                                 
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Invoice No *</label>
                    <input type="text" name="invoice_no" value="{{ old('invoice_no', $PaymentRequestHD->invoice_no) }}" placeholder="Contoh: 2612INV000001" required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('invoice_no') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Invoice Date *</label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', !empty($PaymentRequestHD->invoice_date) ? \Carbon\Carbon::parse($PaymentRequestHD->invoice_date)->format('Y-m-d') : '') }}" 
                            placeholder="Contoh: 26/12/2026" required
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                    @error('invoice_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>  
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Invoice Amount *</label>
                    <input type="numeric" name="invoice_amount" 
                            value="{{ old('invoice_amount', isset($PaymentRequestHD) ? number_format($PaymentRequestHD->invoice_amount, 2, '.', ',') : '') }}" 
                            placeholder="Contoh: 100.000" required
                           class="currency-input w-full pl-10 pr-3.5 py-2 text-sm text-right border border-slate-300 rounded-lg focus:outline-none">
                    @error('invoice_amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>  
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">PO No *</label>
                    <div class="flex items-stretch gap-2">
                        <input type="text" id="po_no" name="po_no" value="{{ old('po_no', $PaymentRequestHD->po_no) }}" placeholder="Contoh: 2612PO000001" required
                            class="flex-1 min-w-0 px-2.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#082454] focus:ring-2 focus:ring-yellow-400/50">
                        <input type="hidden" id="po_id" value="{{  old('po_id', $PaymentRequestHD->po_id) }}"/>
                        <button type="button" name="btn_Modal" onclick="openModal('modalDetailPo')"
                                class="btn-modal shrink-0 px-2 py-1 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            Find
                        </button>
                    </div>
                    @error('po_no') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>        
            </div>            
            <div class="grid grid-cols-1">
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">List Purchase Detail</label>
                <table id="tabel-produk" class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">PO No</th>
                            <th class="py-3 px-4 rounded-tl-md">Item Description</th>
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
                         @forelse($PaymentRequestDetail as $Index => $item)
                         @php
                                $po_id = old('details.' . $item->detail_id . '.po_id' , $item->po_id);
                                $po_no = old('details.' . $item->detail_id . '.po_no' , $item->po_no);

                                $item_desc = old('details.' . $item->detail_id . '.item_description', $item->item_description);
                                $cat_name =  old('details.' . $item->detail_id . '.cat_name', $item->cat_name);                                
                                $cat_id =  old('details.' . $item->detail_id . '.cat_id', $item->cat_id);                                
                                $supplier_name =  old('details.' . $item->detail_id . '.supplier_id', $item->supplier_name);
                                $supplier_id =  old('details.' . $item->detail_id . '.supplier_id', $item->supplier_id);

                                $ItemPrice = old('details.' . $item->detail_id . '.item_price' , $item->item_price );
                                $qty = old('details.' .  $item->detail_id . '.qty' , $item->qty);
                                $itemamount = old('details.' . $item->detail_id . '.item_amount' , $item->item_amount );
                         @endphp
                        <tr> 
                            <td class="py-3 px-4">
                                <span class="font-medium text-slate-700">{{$po_no}}</span>
                                <input type="hidden" name="details[{{$item->detail_id}}][po_id]" value="{{$po_id}}" />
                                <input type="hidden" name="details[{{$item->detail_id}}][po_no]" value="{{$po_no}}" />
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
                            <td colspan="8" class="py-4 px-4 text-center text-sm text-slate-500">Data akan ditambahkan lewat JavaScript</td>
                        </tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                         @php
                            $total_amount = old('total_amount' , $PaymentRequestHD->total_amount);
                        @endphp
                        <tr class="bg-slate-800 text-white text-xs uppercase tracking-wider">
                            <th colspan="6" class="py-3 px-4 text-right">Grand Total</th>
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
                    Simpan Data
                </button>
                <a href="{{ route('paymentrequest.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold uppercase rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>


    <!-- Overlay & Container Modal -->
    <div id="modalDetailPo" style="background-color: rgba(15, 23, 42, 0.6);" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">        
        <!-- Kotak Konten Modal -->
        <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl overflow-hidden transform transition-all">            
            <!-- Header Modal -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">
                    Detail Purchase Order
                </h3>
                <button type="button" onclick="closeModal('modalDetailPo')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">
                    &times;
                </button>
            </div>
            <!-- Body Modal (Isi Form / Tabel) -->
            <div class="p-6 max-h-[70vh] overflow-y-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-600">
                            <th class="py-3 px-4">Pilih</th>
                            <th class="py-3 px-4">PO NO</th>
                            <th class="py-3 px-4">PO Date</th>
                            <th class="py-3 px-4">Supplier Name</th>
                            <th class="py-3 px-4">Description</th>
                            <th class="py-3 px-4">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @foreach($ListPurchaseOrders as $item)
                        <tr>
                            <td class="py-3 px-4">
                                <input type="radio" onclick="PO_Selected()"
                                    id="details[{{ $item['po_id']}}]"
                                    name="po_selector" 
                                    value="{{ $item['po_id']}}"
                                    data-po-no="{{ $item['po_no']}}"
                                    class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer" />
                            </td>
                            <td class="py-3 px-4">{{ $item['po_no'] }}</td>
                            <td class="py-3 px-4">{{ $item['po_date'] }}</td>
                            <td class="py-3 px-4">{{ $item['supplier_name'] }}</td>
                            <td class="py-3 px-4">{{ $item['description'] }}</td>
                            <td class="py-3 px-4 text-right">{{ number_format($item['GrandTotal'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer Modal -->
            <div class="flex justify-end gap-2 px-6 py-4 border-t border-slate-200 bg-slate-50">
                <button type="button" onclick="closeModal('modalDetailPo')" 
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100">
                    Tutup
                </button>
                <button type="button" onclick="closeModal('modalDetailPo')"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Simpan Pilihan
                </button>
            </div>

        </div>
    </div>

    <script>
        function PO_Selected(){
            const POselected = document.querySelector('input[name="po_selector"]:checked');
            if(!POselected){
                alert('Please select one data from the List');
                return false;
            }
            const po_id = POselected.value;
            const po_no = POselected.getAttribute('data-po-no');

            $("#po_id").val(po_id);
            $("#po_no").val(po_no);

            closeModal('modalDetailPo');

            GetListOrder();
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden'); // Kunci scroll layar belakang
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Tutup modal otomatis jika klik area gelap di luar kotak modal
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('modalDetailPo');
            if (event.target === modal) {
                closeModal('modalDetailPo');
            }
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let rowIndex = 0;
                   
            window.hitungGrandTotal = function() {
                let grandTotal = 0;
                // // let table = $('#tabel-produk').DataTable();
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
            $('#tabel-produk tbody').on('input', '.input-harga-display, .input-qty', function() {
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
                table
                    .row($(this).parents('tr'))
                    .remove()
                    .draw(false);

                    hitungGrandTotal(); 
            });

            window.GetListOrder = function(){
                const tbody = document.getElementById("bdy_listorder");
                let po_selected = document.getElementById("po_id").value;

                $('#totalAmount').text(0);
                $('#inputGrandTotal').val(0); 
                $('#chkAll').prop('checked', false);

                if(!po_selected){
                    tbody.innerHTML = "";
                    return
                }
                tbody.innerHTML = `<tr>
                                    <td colspan="8" class="py-4 px-4 text-center text-sm text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>`;

                fetch(`/get-listorderPO/${encodeURIComponent(po_selected)}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === 'success') {
                            if (!result.data || result.data.length === 0) {
                                    tbody.innerHTML = `
                                        <tr>
                                            <td colspan="8" class="py-4 px-4 text-center text-sm text-slate-500">
                                                Tidak ada data aset untuk kategori ini.
                                            </td>
                                        </tr>`;
                                return;
                            }
                            const formatAngka = (angka) => new Intl.NumberFormat('id-ID').format(angka ?? 0);
                            let rows = "";
                            let totalamount = 0;

                            result.data.forEach(item => {
                                rows += `
                                    <tr class="border-b border-slate-200 hover:bg-slate-50 text-sm">
                                        <td class="py-3 px-4">
                                            <span class="font-medium text-slate-700">${item.po_no}</span>
                                            <input type="hidden" name="details[${item.detail_id}][po_no]" value="${item.po_no}" />
                                            <input type="hidden" name="details[${item.detail_id}][po_id]" value="${item.po_id}" />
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
                                            <input type="text" inputmode="numeric" name="details[${item.detail_id}][qty]"  value="${item.qty}"  class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />                                        
                                        </td>
                                        <td class="py-3 px-4 text-right" >
                                            <input type="text" inputmode="numeric"  value="${formatAngka(item.total_amount)}"    class="input-harga-display w-36 min-w-[140px] px-2 py-1 border border-slate-300 rounded text-sm text-right" required />
                                            <input type="hidden" name="details[${item.detail_id}][item_amount]" class="input-total" value="${item.total_amount}" />                                                                                
                                        </td>
                                        <td class="py-3 px-4">
                                            <button type="button" id="btDel" class="btn-hapus px-2.5 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">Hapus</button>
                                        </td>
                                    </tr>`;

                                totalamount += parseFloat(item.total_amount);
                            });
                            tbody.innerHTML = rows;
                            
                            let format_totalamount =formatAngka(totalamount);
                            
                            $("#inputGrandTotal").val(totalamount);
                            document.getElementById('totalAmount').textContent = format_totalamount;
                        } else {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="8" class="py-4 px-4 text-center text-sm text-red-500">
                                        ${result.message || 'Gagal memuat data.'}
                                    </td>
                                </tr>`;
                        }
                    })
                    .catch(error => {
                        alert('cek error');

                        console.error('Error:', error);
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="8" class="py-4 px-4 text-center text-sm text-red-500">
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
