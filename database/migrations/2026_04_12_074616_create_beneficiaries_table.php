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
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id', 20)->unique()->comment('Random unique beneficiary ID');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('barangay_id')->nullable()->constrained('barangays')->onDelete('set null');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->string('gender')->nullable();
            $table->integer('age')->nullable();
            $table->string('spouse_name')->nullable();
            $table->integer('spouse_age')->nullable();
            $table->string('spouse_sex')->nullable();
            $table->date('spouse_birthdate')->nullable();
            $table->string('spouse_occupation')->nullable();
            $table->integer('children')->nullable();
            $table->boolean('is_4ps_member')->default(false);
            $table->string('indigenous_group')->nullable();
            $table->string('other_indigenous_group')->nullable();
            $table->boolean('is_pwd')->default(false);
            $table->string('pwd_type')->nullable();
            $table->string('house_stories')->nullable();
            $table->string('house_materials')->nullable();
            $table->text('house_description')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('contact_number')->nullable();
            $table->text('address')->nullable();
            $table->string('occupation')->nullable();
            $table->integer('family_size')->nullable();
            $table->boolean('has_senior')->default(false);
            $table->boolean('is_solo_parent')->default(false);
            $table->integer('children_count')->nullable();
            $table->integer('criteria_met')->nullable();
            $table->text('interview_notes')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->string('vulnerability_level')->default('medium');
            $table->boolean('is_verified')->default(false);
            $table->string('status')->default('pending');
            $table->date('rejection_date')->nullable();
            $table->date('scheduled_deletion_date')->nullable();
            $table->foreignId('interviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('interviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
