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
        $user = Auth::user()->id;

        $query = PaymentRequestHd::query();
        if($request->filled("search"))
            {
                $search = $request->search;
                $query->where("pr_no","LIKE","%". $search ."%")
                        ->orWhere("po_no","LIKE","%". $search ."%")
                        ->orWhere("description","like","%". $search ."%");

            }
        
        $PaymentRequests = $query->orderby("created_at","desc")
                                ->paginate(25)
                                ->withQueryString();


        return view("transaction.paymentrequest.index", compact("PaymentRequests"));
    }

    public function Create(Request $request)
    {
        $user = Auth::user()->id;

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
        $user = Auth::user()->id;
        $request->validate([
            "description"       => "required|string",
            "invoice_no"        => "required|string",
            "invoice_date"      => "required|string",
            "invoice_amount"    => "required|string",
            "details"           => "required|array|min:1",
            "details.*.cat_id"            => "required|integer",
            "details.*.item_description"  => "required|string",
            "details.*.item_price"        => "required|numeric|min:0",
            "details.*.qty"               => "required|integer",
            "details.*.item_amount"       => "required|numeric|min:0",
        ],[
            'details.required'  => 'Minimal harus ada 1 item product detail',
        ]);


        DB::beginTransaction();
        try{
            $prefix   = date('ym') . '/PR/'; // Menghasilkan "2611/PUR/"
            $lastRecord = DB::table('tr_paymentrequest_hd')
                    ->where('pr_no', 'like', $prefix . '%')
                    ->orderBy('pr_no', 'desc')
                    ->lockForUpdate()
                    ->first();
            $lastSequence   = $lastRecord ? (int) substr($lastRecord->pr_no, -6) : 0;
            $nextId         = $lastSequence + 1;
            $sequence       = str_pad($nextId, 6, '0', STR_PAD_LEFT); // Menghasilkan "000001"
            $pr_no          = $prefix . $sequence;

            $grandTotal = 0;
            $supplier_id = 0;    //$request->detail[0]['supplier_id'] ?? 0;
            $po_id = 0;
            $po_no = "";
            // dd($request->details);

            foreach($request->details as $item){
                $grandTotal += $item['item_amount'];
                $supplier_id = $item['supplier_id'];
                $po_id = $item['po_id'];
                $po_no = $item['po_no'];
            }

            $InvAmount = str_replace('.00','',str_replace(',', '', $request->invoice_amount));
            $header = PaymentRequestHd::create([
                'pr_no'             => $pr_no,
                'po_id'             => $po_id,
                'po_no'             => $po_no,
                'pr_date'           => now(),
                'supplier_id'       => $supplier_id,
                'description'       => $request->description,
                'total_amount'      => $grandTotal,
                'invoice_no'        => $request->invoice_no,
                'invoice_date'      => $request->invoice_date,
                'invoice_amount'    => $InvAmount,
                'invoice_receive_date'  => now(),
                'status'            => 'Request',
                'is_active'         => 1,
                'created_by'        => $user,
            ]);

            $detaildata = [];
            foreach($request->details as $item){
                $detaildata[] = [
                    'cat_id'            => $item['cat_id'],
                    'item_description'   => $item['item_description'],
                    'qty'               => $item['qty'],
                    'item_price'        => $item['item_price'],
                    'item_amount'       => $item['item_amount'],
                    'is_active'         => 1,
                    'created_by'        => $user,
                ];
            }

            $header->details()->createMany($detaildata);                

            DB::commit();
            return redirect()->route('paymentrequest.index')->with('success','Data Payment Request berhasil diInput');

        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menginput : ' . $e->getMessage()
            ], 500);
        }
    }

    public function Edit($id)
    {
        $user = Auth::user()->id;
        $PaymentRequestHD = PaymentRequestHd::findOrFail( $id );
        $PaymentRequestDetail = PaymentRequestHd::Query()
                                    ->join('tr_paymentrequest_dt','tr_paymentrequest_dt.pr_id','=','tr_paymentrequest_hd.id')
                                    ->join('category','category.id','=','tr_paymentrequest_dt.cat_id')
                                    ->join('supplier','supplier.id','=','tr_paymentrequest_hd.supplier_id')
                                    ->join('tr_purchaseorder_dt',function($join){
                                        $join->on('tr_purchaseorder_dt.cat_id','=','tr_paymentrequest_dt.cat_id')
                                            ->on('tr_purchaseorder_dt.item_description','=','tr_paymentrequest_dt.item_description');
                                    })
                                    ->join('tr_purchaseorder_hd','tr_purchaseorder_hd.id','=','tr_purchaseorder_dt.po_id')
                                    ->where('tr_paymentrequest_hd.id',$id)
                                    ->select(
                                        'tr_paymentrequest_dt.id as detail_id',
                                        'tr_paymentrequest_dt.pr_id',
                                        'tr_paymentrequest_dt.cat_id',
                                        'tr_paymentrequest_dt.item_description',
                                        'tr_paymentrequest_dt.item_price',
                                        'tr_paymentrequest_dt.qty',
                                        'tr_paymentrequest_dt.item_amount',
                                        'tr_purchaseorder_hd.id as po_id',
                                        'tr_purchaseorder_hd.po_no',
                                        'category.cat_name',
                                        'supplier.id as supplier_id',
                                        'supplier.supplier_name',
                                    )
                                    ->get();
        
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
        // dd($PaymentRequestHD);
        return view("transaction.paymentrequest.edit", compact("PaymentRequestHD","PaymentRequestDetail","ListPurchaseOrders"));
    }

    public function Update(Request $request, $id)
    {
        $user = Auth::user()->id;
        $request->validate([
            'pr_no'         => 'required|string',
            'po_no'         => 'required|string',
            'description'   => 'required|string',
            'invoice_no'    => 'required|string',
            'details'       => 'required|array|min:1',
            'details.*.cat_id'              => 'required|integer',
            'details.*.item_description'    => 'required|string',
        ],[
            'details.required'          => 'Minimal harus ada 1 item product detail',
        ]);

        DB::beginTransaction();
        try{
            $ExistingHeader = PaymentRequestHd::find($id);
            if(!$ExistingHeader){
                return response()->json([
                'status'  => 'error',
                'message' => 'Data tidak ditemukan: ' ], 404);
            }


            $supplier_id = 0;
            $po_id = 0;
            $po_no = "";
            $GrandTotal = 0;
            foreach($request->details as $item){
                $GrandTotal += $item['item_amount'];
                $supplier_id = $item['supplier_id'];
                $po_id = $item['po_id'];
                $po_no = $item['po_no'];
            }

            $InvAmount = str_replace('.00','',str_replace(',', '', $request->invoice_amount));

            PaymentRequestHd::where('id', $id)->update([
                'total_amount'      => $GrandTotal,
                'description'       => $request->description,
                'invoice_no'        => $request->invoice_no,
                'invoice_date'      => $request->invoice_date,
                'invoice_amount'    => $InvAmount,
                'supplier_id'       => $supplier_id,
                'po_id'             => $po_id,
                'po_no'             => $po_no,
                'updated_at'        => now(),
                'updated_by'        => $user,
            ]); 

            PaymentRequestDt::where('pr_id', $id)->delete();

            $DataDetails = [];
            foreach($request->details as $item){
                $DataDetails[] = [
                    'pr_id'             => $id,
                    'cat_id'            => $item['cat_id'],
                    'item_price'        => $item['item_price'],
                    'item_description'  => $item['item_description'],
                    'qty'               => $item['qty'],
                    'item_amount'       => $item['item_amount'],
                    'is_active'         => 1,
                    'created_by'        => $user,
                ];
            }

            PaymentRequestDt::insert($DataDetails);

             DB::commit();
             return redirect()->route('paymentrequest.index')->with('success','Data Payment Request berhasil diUpdate');
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui: ' . $e->getMessage()
            ], 500);
        }
    }

    public function Show(Request $request, $id)
    {
        $user = Auth::user()->id;

        return view("", compact("user"));
    }
}