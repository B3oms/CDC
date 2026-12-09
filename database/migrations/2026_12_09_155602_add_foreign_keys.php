<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->foreignKeys() as [$table, $column, $references, $onDelete]) {
            $this->addForeignKey($table, $column, $references, $onDelete);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->foreignKeys() as [$table, $column]) {
            $this->dropForeignKey($table, $column);
        }
    }

    /**
     * Every foreign key in the schema: [table, column, referenced table, on delete rule].
     * A null rule means no ON DELETE clause (defaults to RESTRICT).
     */
    private function foreignKeys(): array
    {
        return [
            // users
            ['users', 'role_id', 'roles', 'cascade'],
            ['users', 'barangay_id', 'barangays', 'set null'],

            // locations
            ['barangays', 'municipality_id', 'municipalities', 'cascade'],
            ['barangay_requests', 'requested_by', 'users', 'cascade'],
            ['barangay_requests', 'municipality_id', 'municipalities', 'cascade'],
            ['barangay_requests', 'approved_by', 'users', 'set null'],
            ['barangay_requests', 'barangay_id', 'barangays', 'set null'],
            ['barangay_requests', 'municipality_request_id', 'municipality_requests', 'set null'],
            ['barangay_requests', 'reviewed_by', 'users', 'set null'],
            ['municipality_requests', 'requested_by', 'users', 'cascade'],
            ['municipality_requests', 'approved_by', 'users', 'set null'],
            ['municipality_requests', 'municipality_id', 'municipalities', 'set null'],
            ['municipality_requests', 'reviewed_by', 'users', 'set null'],
            ['location_requests', 'requested_by', 'users', 'cascade'],
            ['location_requests', 'municipality_id', 'municipalities', 'cascade'],
            ['location_requests', 'approved_by', 'users', 'set null'],
            ['household_requests', 'requested_by', 'users', null],
            ['household_requests', 'approved_by', 'users', null],
            ['household_requests', 'barangay_id', 'barangays', null],

            // catalog / inventory
            ['subcategories', 'category_id', 'categories', 'cascade'],
            ['items', 'category_id', 'categories', 'cascade'],
            ['items', 'subcategory_id', 'subcategories', 'set null'],
            ['inventory', 'item_id', 'items', 'cascade'],
            ['inventory_disposals', 'inventory_id', 'inventory', 'cascade'],
            ['inventory_disposals', 'disposed_by', 'users', 'cascade'],
            ['inventory_transactions', 'item_id', 'items', 'cascade'],
            ['inventory_transactions', 'created_by', 'users', 'set null'],
            ['package_items', 'item_id', 'items', 'cascade'],
            ['package_items', 'relief_package_id', 'relief_packages', 'cascade'],

            // calamities / relief
            ['calamities', 'created_by', 'users', 'set null'],
            ['calamity_partners', 'calamity_id', 'calamities', 'cascade'],
            ['calamity_partners', 'barangay_id', 'barangays', 'cascade'],
            ['calamity_barangay', 'calamity_id', 'calamities', 'cascade'],
            ['calamity_barangay', 'barangay_id', 'barangays', 'cascade'],
            ['calamity_barangay', 'submission_id', 'barangay_submissions', 'set null'],
            ['recommendations', 'beneficiary_id', 'beneficiaries', 'cascade'],
            ['recommendations', 'calamity_id', 'calamities', 'cascade'],
            ['relief_events', 'calamity_id', 'calamities', 'set null'],
            ['relief_events', 'created_by', 'users', 'set null'],
            ['relief_events', 'submission_id', 'barangay_submissions', 'set null'],
            ['relief_event_barangays', 'relief_event_id', 'relief_events', 'cascade'],
            ['relief_event_barangays', 'barangay_id', 'barangays', 'cascade'],
            ['relief_event_barangays', 'municipality_id', 'municipalities', 'cascade'],
            ['relief_event_facilitators', 'relief_event_id', 'relief_events', 'cascade'],
            ['relief_event_facilitators', 'user_id', 'users', 'cascade'],
            ['relief_event_beneficiaries', 'relief_event_id', 'relief_events', 'cascade'],
            ['relief_event_beneficiaries', 'barangay_id', 'barangays', 'cascade'],
            ['relief_event_beneficiaries', 'beneficiary_id', 'beneficiaries', 'cascade'],
            ['relief_event_distributed_items', 'relief_event_id', 'relief_events', 'cascade'],
            ['relief_event_distributed_items', 'item_id', 'items', 'cascade'],
            ['distribution_reports', 'relief_event_id', 'relief_events', 'cascade'],
            ['distribution_reports', 'generated_by', 'users', null],
            ['relief_operations', 'calamity_id', 'calamities', 'cascade'],
            ['relief_operations', 'barangay_id', 'barangays', 'cascade'],
            ['relief_operations', 'relief_type_id', 'relief_types', 'cascade'],
            ['relief_operations', 'created_by', 'users', 'set null'],
            ['relief_operation_feedbacks', 'relief_operation_id', 'relief_operations', 'cascade'],
            ['relief_operation_feedbacks', 'barangay_id', 'barangays', 'cascade'],
            ['relief_operation_feedbacks', 'created_by', 'users', 'cascade'],
            ['distributions', 'relief_operation_id', 'relief_operations', 'cascade'],
            ['distributions', 'relief_package_id', 'relief_packages', 'cascade'],
            ['distributions', 'beneficiary_id', 'beneficiaries', 'cascade'],
            ['feedback', 'relief_operation_id', 'relief_operations', 'cascade'],
            ['feedback', 'user_id', 'users', 'cascade'],

            // beneficiaries / households
            ['beneficiaries', 'user_id', 'users', 'set null'],
            ['beneficiaries', 'barangay_id', 'barangays', 'cascade'],
            ['beneficiaries', 'interviewed_by', 'users', 'set null'],
            ['beneficiaries', 'verified_by', 'users', 'set null'],
            ['beneficiary_verifications', 'beneficiary_id', 'beneficiaries', 'cascade'],
            ['beneficiary_verifications', 'verified_by', 'users', 'cascade'],
            ['recommended_beneficiaries', 'barangay_id', 'barangays', 'cascade'],
            ['recommended_beneficiaries', 'submitted_by', 'users', 'cascade'],
            ['recommended_beneficiaries', 'beneficiary_id', 'beneficiaries', 'cascade'],
            ['recommended_beneficiaries', 'recommended_by', 'users', 'cascade'],
            ['households', 'barangay_id', 'barangays', 'cascade'],
            ['households', 'created_by', 'users', 'cascade'],
            ['household_members', 'household_id', 'households', 'cascade'],
            ['submission_evacuees', 'submission_id', 'barangay_submissions', 'cascade'],
            ['submission_evacuees', 'household_id', 'households', null],
            ['barangay_submissions', 'barangay_id', 'barangays', null],
            ['barangay_submissions', 'calamity_id', 'calamities', 'cascade'],
            ['barangay_submissions', 'submitted_by', 'users', null],

            // evacuation
            ['evacuation_centers', 'calamity_id', 'calamities', 'cascade'],
            ['evacuation_centers', 'barangay_id', 'barangays', 'cascade'],
            ['evacuation_reports', 'evacuation_center_id', 'evacuation_centers', 'cascade'],
            ['evacuation_reports', 'calamity_id', 'calamities', 'cascade'],
            ['evacuation_reports', 'barangay_id', 'barangays', 'cascade'],
            ['evacuation_reports', 'reported_by', 'users', 'cascade'],

            // misc
            ['notifications', 'user_id', 'users', 'cascade'],
        ];
    }

    private function addForeignKey(string $table, string $column, string $references, ?string $onDelete): void
    {
        if (! $this->canAddForeignKey($table, $column, $references)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($column, $references, $onDelete) {
            $foreign = $blueprint->foreign($column)->references('id')->on($references);

            if ($onDelete !== null) {
                $foreign->onDelete($onDelete);
            }
        });
    }

    private function dropForeignKey(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        try {
            Schema::table($table, function (Blueprint $blueprint) use ($column) {
                $blueprint->dropForeign([$column]);
            });
        } catch (\Throwable) {
            // Constraint doesn't exist or can't be dropped; continue
        }
    }

    private function canAddForeignKey(string $table, string $column, string $references): bool
    {
        if (! Schema::hasTable($table) || ! Schema::hasTable($references)) {
            return false;
        }

        if (! Schema::hasColumn($table, $column)) {
            return false;
        }

        // Skip if a foreign key already exists on this column
        return DB::selectOne(
            'SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?
               AND REFERENCED_TABLE_NAME = ?',
            [$table, $column, $references]
        ) === null;
    }
};
