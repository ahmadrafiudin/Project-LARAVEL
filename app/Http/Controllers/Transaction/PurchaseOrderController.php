<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequestHd;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Asset;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\PurchaseOrderHd;
use App\Models\PurchaseOrderDt;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrderHd::query();
        
        if($request->filled("search"))
        {
            $search = $request->search;
            $query = $query->where("search","like","%". $search ."%")
                            ->orWhere("","like","%". $search ."%");
        }
        $PurchaseOrders = $query->orderBy("created_at","desc")
                            ->paginate(25)
                            ->withQueryString();

        return view("transaction.purchaseorder.index", compact("PurchaseOrders"));
    }

    public function create()
    {
        $Suppliers = Supplier::query()
                    ->where("is_active",1)
                    ->orderBy('supplier_name','asc')
                    ->pluck('supplier_name','id');

        $PurchaseRequest = PurchaseRequestHd::query()
                            ->join('tr_purchaserequisition_dt','tr_purchaserequisition_dt.purch_id','=','tr_purchaserequisition_hd.id')
                            ->join('category','category.id','=','tr_purchaserequisition_dt.cat_id')
                            ->join('supplier','supplier.id','=','tr_purchaserequisition_hd.supplier_id')
                            ->leftjoin('tr_purchaseorder_dt','tr_purchaseorder_dt.purch_id','=','tr_purchaserequisition_hd.id')
                            ->where('tr_purchaserequisition_hd.is_active',1)
                            ->whereNull('tr_purchaseorder_dt.purch_id')
                            ->select('tr_purchaserequisition_dt.*',
                                    'supplier.id as sup_id',
                                    'supplier.supplier_name',
                                    'category.id as cat_id',
                                    'category.cat_name'
                                    )
                            ->get();
        
        return view('transaction.purchaseorder.create', compact('Suppliers','PurchaseRequest'));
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

                // $tableStatus = DB::select("SHOW TABLE STATUS LIKE 'tr_purchaserequisition_hd'");
                // $nextId      = $tableStatus[0]->Auto_increment ?? 1;

                $prefix   = date('ym') . '/PO/'; // Menghasilkan "2611/PUR/"
                $lastRecord = DB::table('tr_purchaseorder_hd')
                        ->where('po_no', 'like', $prefix . '%')
                        ->orderBy('po_no', 'desc')
                        ->lockForUpdate()
                        ->first();
                $lastSequence = $lastRecord ? (int) substr($lastRecord->purch_no, -6) : 0;
                $nextId      = $lastSequence + 1;
                $sequence = str_pad($nextId, 6, '0', STR_PAD_LEFT); // Menghasilkan "000001"
                $po_no = $prefix . $sequence;
                $po_date = now()->format('Y-m-d');

                $grandTotal = 0;
                foreach ($request->details as $item) {
                    $grandTotal += ($item['qty'] * $item['item_price']);
                }

                $header = PurchaseOrderHd::create([
                    'po_no'      => $po_no,
                    'supplier_id'   => $request->supplier_id,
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
                        'purch_id'          => $item['purch_id'],
                        'item_id'           => $item['item_id'] ?? 0,
                        'cat_id'            => $item['cat_id'],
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
            return redirect()->route('purchaseorder.index')->with('success', 'Data Purchase Order berhasil disimpan!');

        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

    }

    public function Edit(Request $request, $id)
    {

    }

    public function update(Request $request, $id)
    {

    }

    public function show($id)
    {

    }

    public function getListOrderbySupplier($supplier)
    {
        $ListOrder = PurchaseRequestHd::where('supplier_id','=',$supplier)
                        ->join('tr_purchaserequisition_dt','tr_purchaserequisition_dt.purch_id','=','tr_purchaserequisition_hd.id')
                        ->join('category','category.id','=','tr_purchaserequisition_dt.cat_id')
                        ->join('supplier','supplier.id','=','tr_purchaserequisition_hd.supplier_id')
                        ->leftjoin('tr_purchaseorder_dt','tr_purchaseorder_dt.purch_id','=','tr_purchaserequisition_hd.id')
                        ->where('tr_purchaserequisition_hd.is_active',1)
                        ->whereNull('tr_purchaseorder_dt.purch_id')
                        ->orderBy('tr_purchaserequisition_hd.id','asc')
                        ->select(
                            'tr_purchaserequisition_hd.id as purch_id',
                            'tr_purchaserequisition_hd.total_amount as grandTotal',
                            'tr_purchaserequisition_hd.purch_no',
                            'tr_purchaserequisition_dt.id as detail_id',
                            'tr_purchaserequisition_dt.item_description',
                            'tr_purchaserequisition_dt.item_price',
                            'tr_purchaserequisition_dt.qty',
                            'tr_purchaserequisition_dt.item_amount as total_amount',
                            'category.id as cat_id',
                            'category.cat_name',
                            'supplier.id as supplier_id',
                            'supplier.supplier_name'
                        )
                        ->get();

        return response()->json([
                'status' => 'success',
                'message' => 'Get Data Success',
                'data' => $ListOrder
            ]);
    }
}