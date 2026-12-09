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
            if (!Schema::hasColumn('beneficiaries', 'other_indigenous_group')) {
                $table->string('other_indigenous_group')->nullable()->after('indigenous_group');
            }
            if (!Schema::hasColumn('beneficiaries', 'is_solo_parent')) {
                $table->boolean('is_solo_parent')->default(false)->after('has_senior');
            }
            if (!Schema::hasColumn('beneficiaries', 'house_stories')) {
                $table->integer('house_stories')->nullable()->after('pwd_type');
            }
            if (!Schema::hasColumn('beneficiaries', 'house_materials')) {
                $table->enum('house_materials', ['light', 'salvage', 'concrete'])->nullable()->after('house_stories');
            }
            if (!Schema::hasColumn('beneficiaries', 'house_description')) {
                $table->text('house_description')->nullable()->after('house_materials');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = ['other_indigenous_group', 'is_solo_parent', 'house_stories', 'house_materials', 'house_description'];
        $existing = array_filter($columns, fn ($column) => Schema::hasColumn('beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('beneficiaries', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }
};
