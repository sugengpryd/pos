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
        // Schema::create('roles', function (Blueprint $table) {

        Schema::create('stok', function(Blueprint $table){

        $table->id();
        $table->text('produk_id')->nullable();
        $table->text('description')->nullable();
        $table->integer('stok_in')->default(0);
        $table->integer('stok_out')->default(0);
        $table->integer('stok')->default(0);
        $table->text('notes')->nullable();
        $table->timestamp('created_at');
        $table->timestamp('updated_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');

    }
};
