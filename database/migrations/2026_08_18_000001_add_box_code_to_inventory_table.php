<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('inventory', 'box_code')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->string('box_code')->nullable()->after('expiration_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('inventory', 'box_code')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->dropColumn('box_code');
            });
        }
    }
};
