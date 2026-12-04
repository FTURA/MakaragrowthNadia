<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
    $table->string('nim')->nullable();
    $table->string('jurusan')->nullable();
    $table->unsignedSmallInteger('angkatan')->nullable();
    $table->json('minat')->nullable();
    $table->unsignedInteger('xp')->default(0);
    $table->unsignedSmallInteger('level')->default(1);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
