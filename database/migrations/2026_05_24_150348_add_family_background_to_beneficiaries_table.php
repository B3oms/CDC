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
            // Add age field
            if (!Schema::hasColumn('beneficiaries', 'age')) {
                $table->integer('age')->nullable()->after('gender');
            }

            // Mother information
            if (!Schema::hasColumn('beneficiaries', 'mother_name')) {
                $table->string('mother_name')->nullable()->after('age');
            }
            if (!Schema::hasColumn('beneficiaries', 'mother_age')) {
                $table->integer('mother_age')->nullable()->after('mother_name');
            }
            if (!Schema::hasColumn('beneficiaries', 'mother_sex')) {
                $table->string('mother_sex')->nullable()->after('mother_age');
            }
            if (!Schema::hasColumn('beneficiaries', 'mother_birthdate')) {
                $table->date('mother_birthdate')->nullable()->after('mother_sex');
            }

            // Father information
            if (!Schema::hasColumn('beneficiaries', 'father_name')) {
                $table->string('father_name')->nullable()->after('mother_birthdate');
            }
            if (!Schema::hasColumn('beneficiaries', 'father_age')) {
                $table->integer('father_age')->nullable()->after('father_name');
            }
            if (!Schema::hasColumn('beneficiaries', 'father_sex')) {
                $table->string('father_sex')->nullable()->after('father_age');
            }
            if (!Schema::hasColumn('beneficiaries', 'father_birthdate')) {
                $table->date('father_birthdate')->nullable()->after('father_sex');
            }

            // Spouse information
            if (!Schema::hasColumn('beneficiaries', 'spouse_name')) {
                $table->string('spouse_name')->nullable()->after('father_birthdate');
            }
            if (!Schema::hasColumn('beneficiaries', 'spouse_age')) {
                $table->integer('spouse_age')->nullable()->after('spouse_name');
            }
            if (!Schema::hasColumn('beneficiaries', 'spouse_sex')) {
                $table->string('spouse_sex')->nullable()->after('spouse_age');
            }
            if (!Schema::hasColumn('beneficiaries', 'spouse_birthdate')) {
                $table->date('spouse_birthdate')->nullable()->after('spouse_sex');
            }
            if (!Schema::hasColumn('beneficiaries', 'spouse_occupation')) {
                $table->string('spouse_occupation')->nullable()->after('spouse_birthdate');
            }

            // Children information (JSON field to store multiple children)
            if (!Schema::hasColumn('beneficiaries', 'children')) {
                $table->json('children')->nullable()->after('spouse_occupation');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'age',
            'mother_name',
            'mother_age',
            'mother_sex',
            'mother_birthdate',
            'father_name',
            'father_age',
            'father_sex',
            'father_birthdate',
            'spouse_name',
            'spouse_age',
            'spouse_sex',
            'spouse_birthdate',
            'spouse_occupation',
            'children'
        ];

        $existing = array_filter($columns, fn ($column) => Schema::hasColumn('beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('beneficiaries', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }
};
