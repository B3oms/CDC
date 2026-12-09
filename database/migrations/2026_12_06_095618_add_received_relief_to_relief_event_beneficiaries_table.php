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
            if (!Schema::hasColumn('relief_event_beneficiaries', 'received_relief')) {
                $table->boolean('received_relief')->default(false)->after('beneficiary_id');
            }
            if (!Schema::hasColumn('relief_event_beneficiaries', 'received_at')) {
                $table->timestamp('received_at')->nullable()->after('received_relief');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = ['received_relief', 'received_at'];
        $existing = array_filter($columns, fn ($column) => Schema::hasColumn('relief_event_beneficiaries', $column));

        if (!empty($existing)) {
            Schema::table('relief_event_beneficiaries', function (Blueprint $table) use ($existing) {
                $table->dropColumn(array_values($existing));
            });
        }
    }
};
