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
                            ->where('tr_purchaserequisition_hd.is_active',1)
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
                        ->where('tr_purchaserequisition_hd.is_active',1)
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