<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'relief_event_beneficiaries';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('relief_event_id');
        $table->unsignedBigInteger('barangay_id');
        $table->unsignedBigInteger('beneficiary_id');
        $table->timestamps();
        // Shortened index name to avoid MySQL 64-char limit
        $table->unique(['relief_event_id', 'barangay_id', 'beneficiary_id'], 'reb_unique');
    }
};