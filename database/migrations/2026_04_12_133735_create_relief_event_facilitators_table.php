<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'relief_event_facilitators';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('relief_event_id');
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
        $table->unique(['relief_event_id', 'user_id']);
    }
};