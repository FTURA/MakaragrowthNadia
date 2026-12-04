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
       Schema::create('portfolio_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->enum('type', ['pelatihan', 'proyek', 'sertifikat']);
    $table->string('title');
    $table->string('issuer')->nullable();
    $table->text('description')->nullable();
    $table->date('completed_at')->nullable();
    $table->string('file_path')->nullable();
    $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
    $table->uuid('verification_code')->nullable()->unique();
    $table->timestamp('verified_at')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
