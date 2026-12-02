<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0148_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('favourite_dish');
            $table->unsignedInteger('cover_count')->default(0);
            $table->string('contact_name');
            $table->boolean('credit_ok')->default(false);
            $table->string('priority_band');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0148_party');
    }
};
