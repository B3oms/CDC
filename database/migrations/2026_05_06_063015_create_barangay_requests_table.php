<?php

use App\Database\Migrations\SafeMigration;
use Illuminate\Database\Schema\Blueprint;

return new class extends SafeMigration
{
    protected function tableName(): string
    {
        return 'barangay_requests';
    }

    protected function columns($table): void
    {
        $table->id();
        $table->unsignedBigInteger('requested_by');
        $table->unsignedBigInteger('municipality_id');
        $table->string('name');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->text('remarks')->nullable();
        $table->unsignedBigInteger('approved_by')->nullable();
        $table->timestamp('approved_at')->nullable();
        $table->text('rejection_reason')->nullable();
        $table->timestamps();
        $table->index('status');
        $table->index('requested_by');
        $table->index('approved_by');
        $table->index('municipality_id');
    }
};