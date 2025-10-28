<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')
                ->constrained('transfers')
                ->onDelete('restrict');
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->onDelete('restrict');
            $table->unsignedBigInteger('amount');
            $table->string('entry_type');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
