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
            $query = $query->where("po_no","like","%". $search ."%")
                            ->orWhere("description","like","%". $search ."%");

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
                            ->WhereNull('tr_purchaseorder_dt.item_description')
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
            'description'                   => 'required|string',
            'total_amount'                  => 'required|numeric|min:0',
            'details'                       => 'required|array|min:1',
            'details.*.item_description'    => 'required_with:details.*.is_checked',
            'details.*.qty'                 => 'required_with:details.*.is_checked',
            'details.*.item_amount'         => 'required_with:details.*.is_checked',
        ],[
            'details.required'          => 'Minimal harus ada 1 item product detail',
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
                $lastSequence   = $lastRecord ? (int) substr($lastRecord->po_no, -6) : 0;
                $nextId         = $lastSequence + 1;
                $sequence       = str_pad($nextId, 6, '0', STR_PAD_LEFT); // Menghasilkan "000001"
                $po_no          = $prefix . $sequence;
                $po_date        = now()->format('Y-m-d');

                $grandTotal = 0;
                foreach ($request->details as $item) {
                    if(!isset($item['is_checked'])){
                        continue;
                    }
                    $grandTotal += ($item['qty'] * $item['item_price']);
                }

                $header = PurchaseOrderHd::create([
                    'po_no'         => $po_no,
                    'supplier_id'   => $request->supplier_id,
                    'description'   => $request->description,
                    'total_amount'  => $grandTotal,
                    'status'        => 'Request',
                    'is_active'     => $request->is_active ?? 1,
                    'created_by'    => $userId,
                ]);

                $detaildata = [];
                foreach ($request->details as $item) {
                    if(!isset($item['is_checked'])){
                        continue;
                    }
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
        $PurchaseOrderHd = PurchaseOrderHd::findOrFail($id);
        $PurchaseOrderDetail = PurchaseOrderHd::query()
                                ->join('tr_purchaseorder_dt','tr_purchaseorder_dt.po_id','=','tr_purchaseorder_hd.id')
                                ->join('tr_purchaserequisition_hd','tr_purchaserequisition_hd.id','=','tr_purchaseorder_dt.purch_id')
                                ->join('category','category.id','=','tr_purchaseorder_dt.cat_id')
                                ->join('supplier','supplier.id','=','tr_purchaseorder_hd.supplier_id')
                                ->where('tr_purchaseorder_hd.is_active',1) 
                                ->where('tr_purchaseorder_hd.id', $id)
                                ->select(
                                    'tr_purchaseorder_hd.id as po_id',
                                    'tr_purchaseorder_hd.po_no',
                                    'tr_purchaseorder_hd.total_amount',
                                    'tr_purchaseorder_hd.supplier_id',
                                    'supplier.supplier_name',
                                    'tr_purchaseorder_dt.id as detail_id',
                                    'tr_purchaseorder_dt.purch_id',
                                    'tr_purchaserequisition_hd.purch_no',
                                    'tr_purchaseorder_dt.cat_id',
                                    'category.cat_name',
                                    'tr_purchaseorder_dt.item_description',
                                    'tr_purchaseorder_dt.qty',
                                    'tr_purchaseorder_dt.item_price',
                                    'tr_purchaseorder_dt.item_amount'
                                )
                                ->get();
    
        $suppliers = Supplier::query()
                    ->where('is_active',1)
                    ->orderBy('supplier_name','asc')
                    ->pluck('supplier_name','id');
        
        return view('transaction.purchaseorder.edit',compact('PurchaseOrderHd','PurchaseOrderDetail','suppliers'));

    }

    public function update(Request $request, $id)
    {
        $UserID = Auth::id();

        $request->validate([
        'description'                   => 'required|string',
        'total_amount'                  => 'required|numeric|min:0',
        'details'                       => 'required|array|min:1',
        'details.*.item_description'    => 'required_with:details.*.is_checked',
        'details.*.qty'                 => 'required_with:details.*.is_checked',
        'details.*.item_amount'         => 'required_with:details.*.is_checked',
        ],[
            'details.required'          => 'Minimal harus ada 1 item product detail',
        ]);

        DB::beginTransaction();
        try{
            $ExistingHeader = PurchaseOrderHd::findOrFail( $id );
            if(!$ExistingHeader){
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data Header tidak ditemukan  ' 
                ], 404);
            }

            $GrandTotal = 0;
            foreach ($request -> details as $item){
                if(!isset($item['is_checked'])){
                    continue;
                }
                $GrandTotal += $item['item_price'] * $item['qty'];
            }

            PurchaseOrderHd::where('id',$id)->update([
                'supplier_id'   => $request->supplier_id,
                'description'   => $request->description,
                'total_amount'  => $GrandTotal,
            ]);

            PurchaseOrderDt::Where('po_id', $id)->delete();

            // dd($request->details);  // untuk check data di Browser, dan proses di Stop sampe dsisini

            $ArrDetailData = [];
            foreach ($request -> details as $item){
                if(!isset($item['is_checked'])){
                    continue;
                }

                $ArrDetailData[] = [
                    'po_id'             => $id,
                    'purch_id'          => $item['purch_id'],
                    'cat_id'            => $item['cat_id'],
                    'item_description'  => $item['item_description'],
                    'item_price'        => $item['item_price'],
                    'qty'               => $item['qty'],
                    'item_amount'       => $item['item_amount'],
                    'is_active'         => 1,
                    'created_by'        => $UserID, 
                    'updated_at'        => now(),
                    'updated_by'        => $UserID,
                ];
            }

            // dd($ArrDetailData);

            if (!empty($ArrDetailData)) {
                PurchaseOrderDt::insert($ArrDetailData); // Sesuaikan nama Model detail PO-mu
            }

            DB::commit();

            return redirect()->route('purchaseorder.index')->with('success', 'Data Purchase Order berhasil diUpdate!');
            
        } catch (\Exception $e) {
            DB::rollBack();
             return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui: ' . $e->getMessage()
            ], 500);
        }

    }

    public function show($id)
    {

    }

    public function getListOrderbySupplier($supplier)
    {
        $ListOrder = PurchaseRequestHd::query()
                        ->join('tr_purchaserequisition_dt','tr_purchaserequisition_dt.purch_id','=','tr_purchaserequisition_hd.id')
                        ->join('category','category.id','=','tr_purchaserequisition_dt.cat_id')
                        ->join('supplier','supplier.id','=','tr_purchaserequisition_hd.supplier_id')
                        ->leftjoin('tr_purchaseorder_dt',function($join){
                            $join->on('tr_purchaseorder_dt.purch_id','=','tr_purchaserequisition_hd.id')
                                ->on('tr_purchaseorder_dt.item_description','=','tr_purchaserequisition_dt.item_description');
                        })
                        ->where('tr_purchaserequisition_hd.supplier_id','=',$supplier)
                        ->where('tr_purchaserequisition_hd.is_active',1)
                        ->whereNull('tr_purchaseorder_dt.purch_id')
                        ->whereNull('tr_purchaseorder_dt.item_description')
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

    public function getListOrderbyPO($PO)
    {
        $ListOrder = PurchaseOrderHd::query()
                        ->join('tr_purchaseorder_dt','tr_purchaseorder_dt.po_id','=','tr_purchaseorder_hd.id')
                        ->join('tr_purchaserequisition_dt',function($join){
                            $join->on('tr_purchaseorder_dt.purch_id','=','tr_purchaserequisition_dt.purch_id')
                                ->on('tr_purchaseorder_dt.item_description','=','tr_purchaserequisition_dt.item_description');
                        })
                        ->join('tr_purchaserequisition_hd','tr_purchaserequisition_hd.id','=','tr_purchaseorder_dt.purch_id')
                        ->join('category','category.id','=','tr_purchaseorder_dt.cat_id')
                        ->join('supplier','supplier.id','=','tr_purchaseorder_hd.supplier_id')
                        ->where('tr_purchaseorder_dt.po_id','=',$PO)
                        ->where('tr_purchaseorder_hd.is_active',1)
                        ->orderBy('tr_purchaseorder_hd.id','asc')
                        ->select(
                            'tr_purchaseorder_hd.id as po_id',
                            'tr_purchaseorder_hd.po_no',
                            'tr_purchaseorder_hd.total_amount as grandTotal',
                            'tr_purchaseorder_dt.id as detail_id',
                            'tr_purchaseorder_dt.item_description',
                            'tr_purchaseorder_dt.item_price',
                            'tr_purchaseorder_dt.qty',
                            'tr_purchaseorder_dt.item_amount as total_amount',
                            'tr_purchaserequisition_hd.id as purch_id',
                            'tr_purchaserequisition_hd.purch_no',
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