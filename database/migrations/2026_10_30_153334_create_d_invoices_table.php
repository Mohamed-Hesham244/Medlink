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
        Schema::create('d_invoices', function (Blueprint $table) {
           $table->decimal('price');
           $table->decimal('discount');
           $table->unsignedInteger('qty');
           $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
           $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
           $table->softDeletes();
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('d_invoices');
    }
};
