<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'evacuation_reports';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('evacuation_center_id');
        $table->unsignedBigInteger('calamity_id');
        $table->unsignedBigInteger('barangay_id');
        $table->unsignedBigInteger('reported_by');
        $table->integer('household_count')->default(0);
        $table->integer('evacuee_count')->default(0);
        $table->enum('severity_level', ['1', '2', '3', '4', '5'])->default('1');
        $table->decimal('ranking_score', 8, 2)->default(0.00);
        $table->timestamps();
    }
};