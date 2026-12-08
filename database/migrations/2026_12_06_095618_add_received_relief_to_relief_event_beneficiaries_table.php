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
        Schema::table('relief_event_beneficiaries', function (Blueprint $table) {
            $table->boolean('received_relief')->default(false)->after('beneficiary_id');
            $table->timestamp('received_at')->nullable()->after('received_relief');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('relief_event_beneficiaries', function (Blueprint $table) {
            $table->dropColumn(['received_relief', 'received_at']);
        });
    }
};
