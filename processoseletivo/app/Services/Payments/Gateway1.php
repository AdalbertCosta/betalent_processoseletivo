<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Models\Transaction;

class Gateway1 implements PaymentGateway
{
    public function name(): string { return 'Gateway 1'; }

    public function charge(array $payload): array
    {
        $base = rtrim(env('GATEWAY1_URL', 'http://gateway-mock:3001'), '/');

        $res = Http::post($base.'/transactions', [
            'amount'     => $payload['amount_cents'],
            'name'       => $payload['name'],
            'email'      => $payload['email'],
            'cardNumber' => $payload['card_number'],
            'cvv'        => $payload['cvv'],
        ]);

        if ($res->successful()) {
            $j = $res->json();
            return ['ok'=>true, 'external_id'=>$j['id'] ?? null, 'raw'=>$j];
        }
        return ['ok'=>false, 'external_id'=>null, 'raw'=>$res->json()];
    }

    public function refund(Transaction $transaction): array
    {
        $base = rtrim(env('GATEWAY1_URL', 'http://gateway-mock:3001'), '/');
        $res = Http::post($base.'/transactions/'.$transaction->external_id.'/charge_back');
        return ['ok'=>$res->successful(), 'raw'=>$res->json()];
    }
}
