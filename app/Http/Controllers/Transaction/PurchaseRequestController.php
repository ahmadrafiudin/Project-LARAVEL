<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Asset;
use App\Models\PurchaseRequestHd;
use App\Models\PurchaseRequestDt;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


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
        $Assets = Asset::where('is_active','=', 1)
                    ->orderBy('id', 'asc')
                    ->select('id', 'kode_aset', 'nama_aset', 'kategori')
                    ->get();

        $kategoris = [
            'Elektronik & IT',
            'Furnitur Kantor',
            'Kendaraan',
            'Mesin & Peralatan',
        ];
                        

        return view('transaction.purchaserequest.create', compact('kategoris','Assets'));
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
