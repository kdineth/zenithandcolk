<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('method')->default('card'); // card|cod|bank|other
            $table->string('status')->default('pending'); // pending|succeeded|failed|refunded
            $table->string('transaction_id')->nullable()->index();
            $table->json('meta')->nullable(); // gateway payload
            $table->timestamps();

            $table->index(['method', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
