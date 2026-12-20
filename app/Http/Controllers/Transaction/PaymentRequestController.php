<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrderHd;
use App\Models\PurchaseRequestHd;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Asset;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\PaymentRequestHd;
use App\Models\PaymentRequestDt;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PaymentRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PaymentRequestHd::query();
        if($request->filled("search"))
            {
                $search = $request->search;
                $query->where("search","LIKE","%". $search ."%")
                    ->orWhere("","LIKE","%". $search ."%");
            }
        
        $PaymentRequests = $query->orderby("created_at","desc")
                                ->paginate(25)
                                ->withQueryString();


        return view("transaction.paymentrequest.index", compact("PaymentRequests"));
    }

    public function Create(Request $request)
    {
        $user = Auth::user();

        $ListPurchaseOrders = PurchaseOrderHd::Query()
                            ->leftjoin('tr_paymentrequest_hd','tr_paymentrequest_hd.po_id','=','tr_purchaseorder_hd.id')
                            ->leftjoin('supplier','supplier.id','=','tr_purchaseorder_hd.supplier_id')
                            ->where('tr_purchaseorder_hd.is_active',1)
                            ->whereNull('tr_paymentrequest_hd.po_id')
                            ->select(
                                'tr_purchaseorder_hd.id as po_id',
                                'tr_purchaseorder_hd.po_no',
                                'tr_purchaseorder_hd.po_date',
                                'tr_purchaseorder_hd.description',
                                'supplier.supplier_name',
                                'tr_purchaseorder_hd.total_amount as GrandTotal'
                            )
                            ->get();

        return view("transaction.paymentrequest.create", compact("ListPurchaseOrders"));
    }

    public function Store(Request $request)
    {

    }

    public function Edit($id)
    {
        $user = Auth::user();
        
        
        return view("", compact("user"));
    }

    public function Update(Request $request, $id)
    {
        $user = Auth::user();
    }

    public function Show(Request $request, $id)
    {
        $user = Auth::user();

        return view("", compact("user"));
    }
}