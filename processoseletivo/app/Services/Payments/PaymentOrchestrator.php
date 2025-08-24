<?php

namespace App\Services\Payments;

use App\Models\Client;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionProduct;
use Illuminate\Support\Facades\DB;

class PaymentOrchestrator
{
    /** @var array<array{name:string, instance:object}> */
    protected array $gateways;

    public function __construct(Gateway1 $g1, Gateway2 $g2)
    {
        // ordem em runtime virá do banco; aqui só referências
        $this->gateways = [
            ['name' => 'gateway 1', 'instance' => $g1],
            ['name' => 'gateway 2', 'instance' => $g2],
        ];
    }

    public function charge(array $data)
    {
        if (empty($data['amount']) && empty($data['product_id'])) {
            return response()->json(['message' => 'Informe "amount" OU "product_id"'], 422);
        }

        // calcular amount em centavos
        $qty = max(1, (int)($data['quantity'] ?? 1));
        $amountCents = $data['amount'] ?? null;
        $product = null;

        if (!$amountCents && !empty($data['product_id'])) {
            $product = Product::find($data['product_id']);
            $amountCents = (int) round($product->amount * 100) * $qty;
        }

        return DB::transaction(function () use ($data, $amountCents, $product, $qty) {
            $client = Client::firstOrCreate(
                ['email' => $data['email']],
                ['name'  => $data['name']]
            );

            $trx = Transaction::create([
                'client_id'  => $client->id,
                'gateway_id' => null,
                'external_id'=> null,
                'status'     => 'pending',
                'amount'     => $amountCents / 100.0,
            ]);

            $last4 = substr($data['card_number'], -4);

            // pegar gateways ativos do banco na ordem
            $rows = DB::table('gateways')->where('is_active',1)->orderBy('priority')->get();
            if ($rows->isEmpty()) {
                $trx->update(['status' => 'failed']);
                return response()->json(['message'=>'Nenhum gateway ativo'], 422);
            }

            $payload = [
                'amount_cents' => $amountCents,
                'name'         => $data['name'],
                'email'        => $data['email'],
                'card_number'  => $data['card_number'],
                'cvv'          => $data['cvv'],
            ];

            $lastError = null;

            foreach ($rows as $row) {
                // escolher implementação pelo nome
                $impl = $this->matchGateway((string)$row->name);
                if (!$impl) continue;

                $res = $impl->charge($payload);

                if ($res['ok'] === true) {
                    $trx->update([
                        'gateway_id'        => $row->id,
                        'external_id'       => $res['external_id'],
                        'status'            => 'success',
                        'card_last_numbers' => $last4,
                    ]);

                    if ($product) {
                        TransactionProduct::create([
                            'transaction_id' => $trx->id,
                            'product_id'     => $product->id,
                            'quantity'       => $qty,
                        ]);
                    }

                    return response()->json([
                        'message'     => 'Pagamento aprovado ('.$impl->name().')',
                        'transaction' => $trx->fresh(),
                        'gateway'     => $row->name,
                        'gateway_raw' => $res['raw'],
                    ]);
                }

                $lastError = $res['raw'];
            }

            $trx->update(['status' => 'failed']);
            return response()->json(['message'=>'Pagamento não aprovado em nenhum gateway','errors'=>$lastError], 422);
        });
    }

    public function refund(Transaction $transaction)
    {
        // valida estado
        if ($transaction->status !== 'success') {
            return response()->json(['message'=>'Transação não está em estado reembolsável'], 422);
        }

        $row = DB::table('gateways')->where('id', $transaction->gateway_id)->first();
        if (!$row) return response()->json(['message'=>'Gateway da transação não encontrado'], 404);

        $impl = $this->matchGateway((string)$row->name);
        if (!$impl) return response()->json(['message'=>'Implementação do gateway não encontrada'], 404);

        $res = $impl->refund($transaction);

        if ($res['ok'] === true) {
            $transaction->update(['status' => 'refunded']);
            return response()->json([
                'message'     => 'Reembolso aprovado ('.$impl->name().')',
                'transaction' => $transaction->fresh(),
                'gateway_raw' => $res['raw'],
            ]);
        }

        return response()->json(['message'=>'Reembolso recusado','errors'=>$res['raw']], 422);
    }

    private function matchGateway(string $dbName): ?object
    {
        $dbNameLower = strtolower($dbName);
        foreach ($this->gateways as $g) {
            if (str_contains($dbNameLower, '1') && $g['instance'] instanceof Gateway1) return $g['instance'];
            if (str_contains($dbNameLower, '2') && $g['instance'] instanceof Gateway2) return $g['instance'];
        }
        return null;
    }
}
