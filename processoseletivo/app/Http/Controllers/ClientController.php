<?php

namespace App\Http\Controllers;

use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        return Client::query()->select('id','name','email')->paginate(20);
    }

    public function show(Client $client)
    {
        $client->load(['transactions' => function ($q) {
            $q->select('id','client_id','gateway_id','external_id','status','amount','card_last_numbers','created_at');
        }]);
        return $client;
    }
}
