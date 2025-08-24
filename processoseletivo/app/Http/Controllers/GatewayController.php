<?php

namespace App\Http\Controllers;

use App\Models\Gateway;
use App\Http\Requests\GatewayPriorityRequest;

class GatewayController extends Controller
{
    public function index()
    {
        return Gateway::orderBy('priority')->get();
    }

    public function toggle(Gateway $gateway)
    {
        // TODO: autorizar por role
        $gateway->is_active = !$gateway->is_active;
        $gateway->save();

        return response()->json([
            'message' => 'Gateway atualizado',
            'gateway' => $gateway,
        ]);
    }

    public function updatePriority(Gateway $gateway, GatewayPriorityRequest $request)
    {
        // TODO: autorizar por role
        $gateway->priority = $request->integer('priority');
        $gateway->save();

        return response()->json([
            'message' => 'Prioridade atualizada',
            'gateway' => $gateway,
        ]);
    }
}
