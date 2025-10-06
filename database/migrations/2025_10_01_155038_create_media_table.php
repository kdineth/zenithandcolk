<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('disk')->default('public');      // storage disk
            $table->string('path');                         // stored path
            $table->string('type')->default('image');       // image|video|doc
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'is_primary', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
