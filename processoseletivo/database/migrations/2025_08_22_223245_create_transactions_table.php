<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Adiciona as colunas esperadas pelo controller
            if (!Schema::hasColumn('transactions', 'client_id')) {
                $table->unsignedBigInteger('client_id')->after('id');
            }
            if (!Schema::hasColumn('transactions', 'gateway_id')) {
                $table->unsignedBigInteger('gateway_id')->nullable()->after('client_id');
            }
            if (!Schema::hasColumn('transactions', 'external_id')) {
                $table->string('external_id')->nullable()->after('gateway_id');
            }
            if (!Schema::hasColumn('transactions', 'status')) {
                $table->string('status')->default('pending')->after('external_id');
            }
            if (!Schema::hasColumn('transactions', 'amount')) {
                $table->decimal('amount', 10, 2)->after('status');
            }
            if (!Schema::hasColumn('transactions', 'card_last_numbers')) {
                $table->string('card_last_numbers', 4)->nullable()->after('amount');
            }

            // (Opcional) chaves estrangeiras — adicione se quiser validar integridade já
            // Atenção: só descomente se as tabelas/ids existirem e forem compatíveis
            // $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            // $table->foreign('gateway_id')->references('id')->on('gateways')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'client_id')) {
                $table->dropColumn('client_id');
            }
            if (Schema::hasColumn('transactions', 'gateway_id')) {
                $table->dropColumn('gateway_id');
            }
            if (Schema::hasColumn('transactions', 'external_id')) {
                $table->dropColumn('external_id');
            }
            if (Schema::hasColumn('transactions', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('transactions', 'amount')) {
                $table->dropColumn('amount');
            }
            if (Schema::hasColumn('transactions', 'card_last_numbers')) {
                $table->dropColumn('card_last_numbers');
            }
        });
    }
};
