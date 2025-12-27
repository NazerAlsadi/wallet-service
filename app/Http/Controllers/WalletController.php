<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Idempotency;

class WalletController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'owner_name'=>'required',
            'currency'=>'required|size:3'
        ]);

        return Wallet::create($request->all());
    }

    public function index(Request $request) {
        return Wallet::when($request->owner_name, fn($q)=>$q->where('owner_name',$request->owner_name))
                     ->when($request->currency, fn($q)=>$q->where('currency',$request->currency))
                     ->get();
    }

    public function show($id) {
        
        return Wallet::findOrFail($id);
    }

    public function balance($id) {
        return ['balance'=>Wallet::findOrFail($id)->balance];
    }
}
