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
        Schema::create('inventory_disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('inventory')->onDelete('cascade');
            $table->enum('disposal_type', ['throw', 'others']);
            $table->text('other_description')->nullable();
            $table->integer('quantity_disposed');
            $table->foreignId('disposed_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('disposed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_disposals');
    }
};
