<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $col) {
            $col->id();
            $col->string('name')->unique(); // Contoh: 'Non-PO', 'PO Produk'
            $col->timestamps();
        });

        Schema::create('budgets', function (Blueprint $col) {
            $col->id();
            $col->foreignId('category_id')->constrained()->onDelete('cascade');
            $col->decimal('amount', 15, 2); // Jumlah plafon anggaran perusahaan
            $col->decimal('used', 15, 2)->default(0); // Anggaran yang sudah terpakai
            $col->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('categories');
    }
};