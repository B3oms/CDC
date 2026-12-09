<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'calamity_partners';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('calamity_id');
        $table->unsignedBigInteger('barangay_id');
        $table->timestamps();
    }
};