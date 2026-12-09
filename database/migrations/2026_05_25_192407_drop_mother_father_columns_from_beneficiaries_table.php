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
        $columns = [
            'mother_name',
            'mother_age',
            'mother_sex',
            'mother_birthdate',
            'mother_deceased',
            'father_name',
            'father_age',
            'father_sex',
            'father_birthdate',
            'father_deceased',
        ];

        $existing = array_filter($columns, fn ($column) => Schema::hasColumn('beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('beneficiaries', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'mother_name',
            'mother_age',
            'mother_sex',
            'mother_birthdate',
            'mother_deceased',
            'father_name',
            'father_age',
            'father_sex',
            'father_birthdate',
            'father_deceased',
        ];

        $existing = array_filter($columns, fn ($column) => !Schema::hasColumn('beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('beneficiaries', function (Blueprint $table) use ($existing) {
                if (in_array('mother_name', $existing)) {
                    $table->string('mother_name')->nullable();
                }
                if (in_array('mother_age', $existing)) {
                    $table->integer('mother_age')->nullable();
                }
                if (in_array('mother_sex', $existing)) {
                    $table->string('mother_sex')->nullable();
                }
                if (in_array('mother_birthdate', $existing)) {
                    $table->date('mother_birthdate')->nullable();
                }
                if (in_array('mother_deceased', $existing)) {
                    $table->boolean('mother_deceased')->default(false);
                }
                if (in_array('father_name', $existing)) {
                    $table->string('father_name')->nullable();
                }
                if (in_array('father_age', $existing)) {
                    $table->integer('father_age')->nullable();
                }
                if (in_array('father_sex', $existing)) {
                    $table->string('father_sex')->nullable();
                }
                if (in_array('father_birthdate', $existing)) {
                    $table->date('father_birthdate')->nullable();
                }
                if (in_array('father_deceased', $existing)) {
                    $table->boolean('father_deceased')->default(false);
                }
            });
        }
    }
};
