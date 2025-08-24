<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Requests\PurchaseRequest;
use App\Services\Payments\PaymentOrchestrator;

class TransactionController extends Controller
{
    // sua store atual pode ser substituída para usar o orchestrator,
    // mas mantenha a mesma validação do PurchaseRequest
    public function store(PurchaseRequest $request, PaymentOrchestrator $payments)
    {
        $result = $payments->charge($request->validated());
        return $result; // já retorna JSON estruturado do serviço
    }

    public function index()
    {
        return Transaction::query()
            ->select('id','client_id','gateway_id','external_id','status','amount','card_last_numbers','created_at')
            ->latest()->paginate(20);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['client','products']);
        return $transaction;
    }

    public function refund(Transaction $transaction, PaymentOrchestrator $payments)
    {
        // TODO: autorizar por role (admin/operator)
        $result = $payments->refund($transaction);
        return $result;
    }
}
