<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('household_members')) {
            Schema::create('household_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('household_id');
            $table->string('name');
            $table->integer('age');
            $table->string('sex');
            $table->string('relationship_to_head');
            $table->timestamps();
            
            $table->index('household_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('household_members');
    }
};
