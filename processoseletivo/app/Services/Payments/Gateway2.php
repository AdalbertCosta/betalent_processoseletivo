<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Models\Transaction;

class Gateway2 implements PaymentGateway
{
    public function name(): string { return 'Gateway 2'; }

    public function charge(array $payload): array
    {
        $base   = rtrim(env('GATEWAY2_URL', 'http://gateway-mock:3002'), '/');
        $token  = env('GATEWAY2_AUTH_TOKEN');
        $secret = env('GATEWAY2_AUTH_SECRET');

        $res = Http::withHeaders([
            'Gateway-Auth-Token'  => $token,
            'Gateway-Auth-Secret' => $secret,
        ])->post($base.'/transacoes', [
            'valor'        => $payload['amount_cents'],
            'nome'         => $payload['name'],
            'email'        => $payload['email'],
            'numeroCartao' => $payload['card_number'],
            'cvv'          => $payload['cvv'],
        ]);

        if ($res->successful()) {
            $j = $res->json();
            return ['ok'=>true, 'external_id'=>$j['id'] ?? null, 'raw'=>$j];
        }
        return ['ok'=>false, 'external_id'=>null, 'raw'=>$res->json()];
    }

    public function refund(Transaction $transaction): array
    {
        $base   = rtrim(env('GATEWAY2_URL', 'http://gateway-mock:3002'), '/');
        $token  = env('GATEWAY2_AUTH_TOKEN');
        $secret = env('GATEWAY2_AUTH_SECRET');

        $res = Http::withHeaders([
            'Gateway-Auth-Token'  => $token,
            'Gateway-Auth-Secret' => $secret,
        ])->post($base.'/transacoes/reembolso', [
            'id' => $transaction->external_id,
        ]);

        return ['ok'=>$res->successful(), 'raw'=>$res->json()];
    }
}
