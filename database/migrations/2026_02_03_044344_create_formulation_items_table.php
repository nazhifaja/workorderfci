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
        Schema::create('formulation_items', function (Blueprint $table) {
            $table->id();
            $table->integer('formulation_id');
            $table->integer('product_id');
            $table->integer('quantity')->default(1);
            $table->string('note')->nullable();
            $table->timestamps();
            
            // Index for better query performance
            $table->index('formulation_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulation_items');
    }
};
