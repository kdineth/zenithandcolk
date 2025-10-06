<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->string('name');            // e.g., Zenith & Co - Kandy
            $t->string('city');            // Kandy / Colombo / Matara
            $t->string('address')->nullable();
            $t->string('phone')->nullable();
            $t->string('image_url')->nullable();   // full URL or Storage::url(...)
            $t->decimal('lat', 10, 7);     // required
            $t->decimal('lng', 10, 7);     // required
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
