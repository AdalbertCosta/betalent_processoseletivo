<?php

namespace App\Services\Payments\Contracts;

use App\Models\Transaction;

interface PaymentGateway
{
    public function name(): string;
    public function charge(array $payload): array;  // deve retornar ['ok'=>bool, 'external_id'=>?, 'raw'=>?]
    public function refund(Transaction $transaction): array; // idem
}
