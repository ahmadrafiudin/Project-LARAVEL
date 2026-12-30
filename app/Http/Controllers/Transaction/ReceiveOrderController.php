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

class ReceiveOrderController extends Controller
{
    public function index()
    {
        $user = Auth::user()->id;

        return view('transaction.receiveorder.index');
    }

    public function create()
    {
        $user = Auth::user()->id;
        $suppliers = Supplier::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $purchaseOrders = PurchaseOrderHd::where('is_active', 1)->get();

        return view('transaction.receiveorder.create', compact('suppliers', 'categories', 'purchaseOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pr_no' => 'required',
            'pr_date' => 'required|date',
            'po_id' => 'required|exists:tr_purchaseorder_hd,id',
            'po_no' => 'required',
            'supplier_id' => 'required|exists:ms_supplier,id',
            'description' => 'nullable|string',
            'total_amount' => 'required|numeric',
            'invoice_no' => 'nullable|string',
            'invoice_amount' => 'nullable|numeric',
            'invoice_date' => 'nullable|date',
            'invoice_receive_date' => 'nullable|date',
        ]);

        $receiveOrderHd = new ReceiveOrderHd();
        $receiveOrderHd->pr_no = $request->input('pr_no');
        $receiveOrderHd->pr_date = $request->input('pr_date');
        $receiveOrderHd->po_id = $request->input('po_id');
        $receiveOrderHd->po_no = $request->input('po_no');
        $receiveOrderHd->supplier_id = $request->input('supplier_id');
        $receiveOrderHd->description = $request->input('description');
        $receiveOrderHd->total_amount = $request->input('total_amount');
        $receiveOrderHd->invoice_no = $request->input('invoice_no');
        $receiveOrderHd->invoice_amount = $request->input('invoice_amount');
        $receiveOrderHd->invoice_date = $request->input('invoice_date');
        $receiveOrderHd->invoice_receive_date = $request->input('invoice_receive_date');
        $receiveOrderHd->status = 1; // Set status to 1 (active)
        $receiveOrderHd->is_active = 1; // Set is_active to 1 (active)
        $receiveOrderHd->created_by = Auth::user()->id;
        $receiveOrderHd->updated_by = Auth::user()->id;
        $receiveOrderHd->save();

        return redirect()->route('transaction.receiveorder.index')->with('success', 'Receive Order created successfully.');
    }

    public function edit($id)
    {
        $receiveOrderHd = ReceiveOrderHd::findOrFail($id);
        $suppliers = Supplier::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        $purchaseOrders = PurchaseOrderHd::where('is_active', 1)->get();

        return view('transaction.receiveorder.edit', compact('receiveOrderHd', 'suppliers', 'categories', 'purchaseOrders'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pr_no' => 'required',
            'pr_date' => 'required|date',
            'po_id' => 'required|exists:tr_purchaseorder_hd,id',
            'po_no' => 'required',
            'supplier_id' => 'required|exists:ms_supplier,id',
            'description' => 'nullable|string',
            'total_amount' => 'required|numeric',
            'invoice_no' => 'nullable|string',
            'invoice_amount' => 'nullable|numeric',
            'invoice_date' => 'nullable|date',
            'invoice_receive_date' => 'nullable|date',
        ]);

        $receiveOrderHd = ReceiveOrderHd::findOrFail($id);
        $receiveOrderHd->pr_no = $request->input('pr_no');
        $receiveOrderHd->pr_date = $request->input('pr_date');
        $receiveOrderHd->po_id = $request->input('po_id');
        $receiveOrderHd->po_no = $request->input('po_no');
        $receiveOrderHd->supplier_id = $request->input('supplier_id');
        $receiveOrderHd->description = $request->input('description');
        $receiveOrderHd->total_amount = $request->input('total_amount');
        $receiveOrderHd->invoice_no = $request->input('invoice_no');
        $receiveOrderHd->invoice_amount = $request->input('invoice_amount');
        $receiveOrderHd->invoice_date = $request->input('invoice_date');
        $receiveOrderHd->invoice_receive_date = $request->input('invoice_receive_date');
        $receiveOrderHd->updated_by = Auth::user()->id;
        $receiveOrderHd->save();

        return redirect()->route('transaction.receiveorder.index')->with('success', 'Receive Order updated successfully.');
    }

    public function destroy($id)
    {
        $receiveOrderHd = ReceiveOrderHd::findOrFail($id);
        $receiveOrderHd->is_active = 0; // Set is_active to 0 (inactive)
        $receiveOrderHd->updated_by = Auth::user()->id;
        $receiveOrderHd->save();

        return redirect()->route('transaction.receiveorder.index')->with('success', 'Receive Order deleted successfully.');
    }

    public function show($id)
    {
        $receiveOrderHd = ReceiveOrderHd::with('details')->findOrFail($id);
        return view('transaction.receiveorder.show', compact('receiveOrderHd'));
    }
}