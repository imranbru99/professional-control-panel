<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0630_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->string('money_state');
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->boolean('receipt_sent')->default(false);
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0630_cash');
    }
};
