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
    Schema::create('transactions', function (Blueprint $table) {

        $table->id();

        $table->string('invoice')->unique();

        $table->foreignId('customer_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->foreignId('package_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->decimal('berat', 8, 2);

        $table->decimal('harga', 10, 2);

        $table->decimal('total', 10, 2);

        $table->enum('status', [
            'Diterima',
            'Dicuci',
            'Disetrika',
            'Selesai',
            'Diambil'
        ])->default('Diterima');

        $table->date('tanggal');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
