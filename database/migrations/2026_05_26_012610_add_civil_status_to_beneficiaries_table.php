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
        if (!Schema::hasColumn('beneficiaries', 'civil_status')) {
            Schema::table('beneficiaries', function (Blueprint $table) {
                $table->string('civil_status')->nullable()->after('gender');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('beneficiaries', 'civil_status')) {
            Schema::table('beneficiaries', function (Blueprint $table) {
                $table->dropColumn('civil_status');
            });
        }
    }
};
