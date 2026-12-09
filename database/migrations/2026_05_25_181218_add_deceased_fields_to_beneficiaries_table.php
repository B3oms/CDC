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
            if (!Schema::hasColumn('beneficiaries', 'mother_deceased')) {
                $table->boolean('mother_deceased')->default(false)->after('mother_birthdate');
            }
            if (!Schema::hasColumn('beneficiaries', 'father_deceased')) {
                $table->boolean('father_deceased')->default(false)->after('father_birthdate');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = ['mother_deceased', 'father_deceased'];
        $existing = array_filter($columns, fn ($column) => Schema::hasColumn('beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('beneficiaries', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }
};
