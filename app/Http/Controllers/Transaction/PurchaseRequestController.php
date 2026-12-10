<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Asset;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\PurchaseRequestHd;
use App\Models\PurchaseRequestDt;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class PurchaseRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseRequestHd::query();
        if($request->filled('search'))
            {
                $search = $request->search;
                $query->where('purch_no','LIKE','%'. $search .'%')
                            ->orWhere('description','LIKE','%'. $search .'%');
            }   
        
        $PurchaseRequests = $query->orderBy('id','desc')
                            ->paginate(25)
                            ->withQueryString();

        return view('transaction.purchaserequest.index',compact('PurchaseRequests'));
    }

    public function create()
    {
        $kategoris = Category::where('is_active', 1)
                    ->orderBy('cat_name', 'asc')
                    ->pluck('cat_name', 'id');

        $suppliers = Supplier::where('is_active', 1)
                    ->orderBy('supplier_name', 'asc')
                    ->pluck('supplier_name', 'id');
                        

        return view('transaction.purchaserequest.create', compact('kategoris','suppliers'));
    }

    public function store(Request $request)
    {
         $request->validate([
            'description'                => 'required|string',
            'total_amount'               => 'required|numeric|min:0',
            'details'                    => 'required|array|min:1',
            'details.*.item_description' => 'required|string',
            'details.*.item_price'       => 'required|numeric|min:0',
            'details.*.qty'              => 'required|integer|min:1',
        ], [
            'details.required' => 'Minimal harus ada 1 item produk di dalam List Purchase Detail.',
        ]);
    

        try{
            DB::transaction(function () use ($request) {
                $userId = Auth::id() ?? 1;

                $tableStatus = DB::select("SHOW TABLE STATUS LIKE 'tr_purchaserequisition_hd'");
                $nextId      = $tableStatus[0]->Auto_increment ?? 1;
                $prefix   = date('ym') . '/PUR/'; // Menghasilkan "2611/PUR/"
                $sequence = str_pad($nextId, 6, '0', STR_PAD_LEFT); // Menghasilkan "000001"
                $purch_no = $prefix . $sequence;
                $purch_date = now()->format('Y-m-d');

                $grandTotal = 0;
                foreach ($request->details as $item) {
                    $grandTotal += ($item['qty'] * $item['item_price']);
                }

                $header = PurchaseRequestHd::create([
                    'purch_no'      => $purch_no,
                    'description'   => $request->description,
                    'total_amount'  => $grandTotal,
                    'status'        => 'Request',
                    'is_active'     => $request->is_active ?? 1,
                    'created_by'    => $userId,
                ]);

                $detaildata = [];
                foreach ($request->details as $item) {
                    $item_amount = $item['item_price'] * $item['qty'];
                    $sekarang = now()->format('Y-m-d:H:i:s');
                    $detaildata[] = [
                        'item_id'           => $item['item_id'],
                        'item_description'  => $item['item_description'],
                        'item_price'        => $item['item_price'],
                        'qty'               => $item['qty'],
                        'item_amount'       => $item_amount,
                        'created_by'        => $userId,
                    ];
                }
                // C. Simpan semua detail sekaligus (otomatis mengisi gm_id)
                $header->details()->createMany($detaildata);                
            });
            return redirect()->route('purchaserequest.index')->with('success', 'Data Purchase Request berhasil disimpan!');

        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }



        // 1. Validasi Input Header & Detail
        // $validator = Validator::make($request->all(), [
        //     'tanggal'            => 'required|date',
        //     'keterangan'         => 'nullable|string|max:255',
        //     'items'              => 'required|array|min:1',
        //     'items.*.item_code'  => 'required|string',
        //     'items.*.item_name'  => 'required|string',
        //     'items.*.qty'        => 'required|integer|min:1',
        //     'items.*.unit_price' => 'required|numeric|min:0',
        //     'items.*.amount'     => 'required|numeric|min:0',
        // ], [
        //     'items.required' => 'Detail aset tidak boleh kosong.',
        //     'items.min'      => 'Pilih minimal 1 aset untuk disimpan.',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'status'  => 'error',
        //         'message' => $validator->errors()->first()
        //     ], 422);
        // }

        // DB::beginTransaction();
        // try {
        //     // Hitung ulang Grand Total di sisi server demi keamanan data
        //     $grandTotal = 0;
        //     foreach ($request->items as $item) {
        //         $grandTotal += ($item['qty'] * $item['unit_price']);
        //     }

        //     // 2. Simpan ke Tabel Header (Sesuaikan nama tabel & kolom Anda)
        //     $purchaseId = DB::table('purchase_headers')->insertGetId([
        //         'no_transaksi' => 'PO-' . date('YmdHis'), // Contoh nomor otomatis
        //         'tanggal'      => $request->tanggal,
        //         'keterangan'   => $request->keterangan,
        //         'grand_total'  => $grandTotal,
        //         'created_by'   => Auth::id(),
        //         'created_at'   => now(),
        //         'updated_at'   => now(),
        //     ]);

        //     // 3. Siapkan Data Detail
        //     $detailData = [];
        //     foreach ($request->items as $item) {
        //         $detailData[] = [
        //             'purchase_id' => $purchaseId,
        //             'item_code'   => $item['item_code'],
        //             'item_name'   => $item['item_name'],
        //             'qty'         => $item['qty'],
        //             'unit_price'  => $item['unit_price'],
        //             'amount'      => $item['qty'] * $item['unit_price'],
        //             'created_at'  => now(),
        //             'updated_at'  => now(),
        //         ];
        //     }

        //     // 4. Simpan ke Tabel Detail sekaligus (Batch Insert)
        //     DB::table('purchase_details')->insert($detailData);

        //     DB::commit();

        //     return response()->json([
        //         'status'       => 'success',
        //         'message'      => 'Data pembelian aset berhasil disimpan!',
        //         'redirect_url' => route('purchase-asset.index') // Sesuaikan nama route index Anda
        //     ]);

        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     return response()->json([
        //         'status'  => 'error',
        //         'message' => 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage()
        //     ], 500);
        // }
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'tanggal'            => 'required|date',
            'keterangan'         => 'nullable|string|max:255',
            'items'              => 'required|array|min:1',
            'items.*.item_code'  => 'required|string',
            'items.*.item_name'  => 'required|string',
            'items.*.qty'        => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.amount'     => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Cek apakah data transaksi ada
        $existingHeader = DB::table('purchase_headers')->where('id', $id)->first();
        if (!$existingHeader) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data transaksi tidak ditemukan!'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Hitung ulang Grand Total di sisi server
            $grandTotal = 0;
            foreach ($request->items as $item) {
                $grandTotal += ($item['qty'] * $item['unit_price']);
            }

            // 2. Update Tabel Header
            DB::table('purchase_headers')->where('id', $id)->update([
                'tanggal'     => $request->tanggal,
                'keterangan'  => $request->keterangan,
                'grand_total' => $grandTotal,
                'updated_by'  => Auth::id(),
                'updated_at'  => now(),
            ]);

            // 3. Hapus seluruh detail lama milik transaksi ini
            DB::table('purchase_details')->where('purchase_id', $id)->delete();

            // 4. Masukkan ulang daftar detail yang terbaru
            $detailData = [];
            foreach ($request->items as $item) {
                $detailData[] = [
                    'purchase_id' => $id,
                    'item_code'   => $item['item_code'],
                    'item_name'   => $item['item_name'],
                    'qty'         => $item['qty'],
                    'unit_price'  => $item['unit_price'],
                    'amount'      => $item['qty'] * $item['unit_price'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }

            DB::table('purchase_details')->insert($detailData);

            DB::commit();

            return response()->json([
                'status'       => 'success',
                'message'      => 'Data pembelian aset berhasil diperbarui!',
                'redirect_url' => route('purchase-asset.index') // Sesuaikan nama route index Anda
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui: ' . $e->getMessage()
            ], 500);
        }
    }


    public function getAssetbyKategori($kategori)
    {
        $listasset = Asset::where('Kategori','=',$kategori)
                        ->where('is_active','=',1)
                        ->orderBy('id','asc')
                        ->get();

        return response()->json([
                'status' => 'success',
                'message' => 'Get Data Success',
                'data' => $listasset
            ]);
    }

}
