<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\Idempotency;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    private function handleIdempotency($key) {
        return Idempotency::where('key',$key)->first();
    }

    public function deposit(Request $request, $id) {
        $key = $request->header('Idempotency-Key');
        if($existing = $this->handleIdempotency($key)) {
            return json_decode($existing->response, true);
        }

        $request->validate(['amount'=>'required|integer|min:1']);
        $wallet = Wallet::findOrFail($id);

        DB::transaction(function() use ($wallet, $request, $key) {
            $wallet->increment('balance', $request->amount);
            $tx = $wallet->transactions()->create([
                'type'=>'deposit',
                'amount'=>$request->amount,
                'idempotency_key'=>$key
            ]);
            Idempotency::create(['key'=>$key,'response'=>json_encode($tx)]);
        });

        return ['status'=>'success'];
    }

    public function withdraw(Request $request, $id) {
        $key = $request->header('Idempotency-Key');
        if($existing = $this->handleIdempotency($key)) {
            return json_decode($existing->response, true);
        }

        $request->validate(['amount'=>'required|integer|min:1']);
        $wallet = Wallet::findOrFail($id);

        if($wallet->balance < $request->amount){
            return response()->json(['error'=>'Insufficient balance'],422);
        }

        DB::transaction(function() use ($wallet,$request,$key){
            $wallet->decrement('balance',$request->amount);
            $tx = $wallet->transactions()->create([
                'type'=>'withdraw',
                'amount'=>$request->amount,
                'idempotency_key'=>$key
            ]);
            Idempotency::create(['key'=>$key,'response'=>json_encode($tx)]);
        });

        return ['status'=>'success'];
    }

    public function index(Request $request,$id){
        return Transaction::where('wallet_id',$id)
            ->when($request->type, fn($q)=>$q->where('type',$request->type))
            ->orderBy('created_at')
            ->paginate(10);
    }
}
