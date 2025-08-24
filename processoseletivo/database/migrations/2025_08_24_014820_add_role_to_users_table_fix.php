<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Se a coluna já existir, dropar primeiro (cautela: perde os dados)
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }

        // Criar novamente de forma padronizada
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin','operator','user'])
                  ->default('user')
                  ->after('password');
        });
    }

    public function down(): void
    {
        // Reverte: remove a coluna se existir
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
