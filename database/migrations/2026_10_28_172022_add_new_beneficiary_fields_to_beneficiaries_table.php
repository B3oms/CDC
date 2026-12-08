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
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('other_indigenous_group')->nullable()->after('indigenous_group');
            $table->boolean('is_solo_parent')->default(false)->after('has_senior');
            $table->integer('house_stories')->nullable()->after('pwd_type');
            $table->enum('house_materials', ['light', 'salvage', 'concrete'])->nullable()->after('house_stories');
            $table->text('house_description')->nullable()->after('house_materials');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn(['other_indigenous_group', 'is_solo_parent', 'house_stories', 'house_materials', 'house_description']);
        });
    }
};
