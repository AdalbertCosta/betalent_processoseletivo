<?php

use Illuminate\Support\Facades\Http;
use App\Models\Product;

it('aprova pagamento no gateway 1', function () {
    // seed gateway 1 ativo
    DB::table('gateways')->truncate();
    DB::table('gateways')->insert([
        ['name'=>'Gateway 1','is_active'=>1,'priority'=>1,'created_at'=>now(),'updated_at'=>now()],
    ]);

    Http::fake([
        'gateway-mock:3001/transactions' => Http::response(['id'=>'abc-123'], 201),
    ]);

    $payload = [
        'amount'      => 1200,
        'name'        => 'Tester',
        'email'       => 't@example.com',
        'card_number' => '5569000000006063',
        'cvv'         => '010',
    ];

    $res = $this->postJson('/api/purchase', $payload);
    $res->assertStatus(200)->assertJsonFragment(['message'=>'Pagamento aprovado (Gateway 1)']);
});

it('faz fallback para gateway 2', function () {
    DB::table('gateways')->truncate();
    DB::table('gateways')->insert([
        ['name'=>'Gateway 1','is_active'=>1,'priority'=>1,'created_at'=>now(),'updated_at'=>now()],
        ['name'=>'Gateway 2','is_active'=>1,'priority'=>2,'created_at'=>now(),'updated_at'=>now()],
    ]);

    Http::fake([
        'gateway-mock:3001/transactions' => Http::response(['error'=>'fail'], 422),
        'gateway-mock:3002/transacoes'   => Http::response(['id'=>'g2-999'], 201),
    ]);

    $payload = [
        'amount'      => 990,
        'name'        => 'Tester',
        'email'       => 't@example.com',
        'card_number' => '5569000000006063',
        'cvv'         => '010',
    ];

    $res = $this->postJson('/api/purchase', $payload);
    $res->assertStatus(200)->assertJsonFragment(['message'=>'Pagamento aprovado (Gateway 2)']);
});
