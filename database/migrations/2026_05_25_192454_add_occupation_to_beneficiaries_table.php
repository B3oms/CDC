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
        if (!Schema::hasColumn('beneficiaries', 'occupation')) {
            Schema::table('beneficiaries', function (Blueprint $table) {
                $table->string('occupation')->nullable()->after('address');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('beneficiaries', 'occupation')) {
            Schema::table('beneficiaries', function (Blueprint $table) {
                $table->dropColumn('occupation');
            });
        }
    }
};
