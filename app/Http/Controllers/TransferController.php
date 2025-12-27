<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Idempotency;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
     public function store(Request $request){
        $key = $request->header('Idempotency-Key');
        if($existing = Idempotency::where('key',$key)->first()){
            return json_decode($existing->response,true);
        }

        $request->validate([
            'from_wallet_id'=>'required',
            'to_wallet_id'=>'required|different:from_wallet_id',
            'amount'=>'required|integer|min:1'
        ]);

        $from = Wallet::findOrFail($request->from_wallet_id);
        $to   = Wallet::findOrFail($request->to_wallet_id);

        if($from->currency !== $to->currency){
            return response()->json(['error'=>'Currency mismatch'],422);
        }

        if($from->balance < $request->amount){
            return response()->json(['error'=>'Insufficient funds'],422);
        }

        DB::transaction(function() use ($from,$to,$request,$key){
            $from->decrement('balance',$request->amount);
            $to->increment('balance',$request->amount);

            $from->transactions()->create([
                'type'=>'transfer_out',
                'amount'=>$request->amount,
                'related_wallet_id'=>$to->id,
                'idempotency_key'=>$key
            ]);

            $to->transactions()->create([
                'type'=>'transfer_in',
                'amount'=>$request->amount,
                'related_wallet_id'=>$from->id,
                'idempotency_key'=>$key
            ]);

            Idempotency::create(['key'=>$key,'response'=>json_encode(['status'=>'success'])]);
        });

        return ['status'=>'success'];
    }
}
