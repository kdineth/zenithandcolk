<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            // Ensure FK support
            $table->engine = 'InnoDB';

            $table->id();
            // BIGINT UNSIGNED + index + FK to users.id (also BIGINT UNSIGNED)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            // for guests
            $table->string('session_id')->nullable()->index();

            $table->string('status')->default('active'); // active|converted|abandoned
            $table->timestamps();

            // helpful uniqueness (multiple NULLs allowed; OK)
            $table->unique(['user_id', 'status'], 'carts_user_status_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
