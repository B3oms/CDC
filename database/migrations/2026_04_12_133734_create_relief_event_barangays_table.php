<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'relief_event_barangays';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('relief_event_id');
        $table->unsignedBigInteger('barangay_id');
        $table->unsignedBigInteger('municipality_id');
        $table->timestamps();
        $table->unique(['relief_event_id', 'barangay_id']);
    }
};