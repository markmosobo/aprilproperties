
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Add reconciliation tracking to existing tenancies.
         */
        Schema::table('pms_tenancies', function (Blueprint $table) {
            $table->unsignedInteger('superseded_by_tenancy_id')
                ->nullable()
                ->after('status');

            $table->timestamp('reconciled_at')
                ->nullable()
                ->after('superseded_by_tenancy_id');

            $table->index(
                'superseded_by_tenancy_id',
                'pms_tenancies_superseded_by_index'
            );
        });

        /*
         * Maintain an audit trail of tenancy reconciliations.
         */
        Schema::create('pms_tenancy_reconciliations', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->uuid('batch_id');

            $table->unsignedInteger('duplicate_tenancy_id');

            $table->unsignedInteger('canonical_tenancy_id');

            $table->unsignedInteger('original_tenant_id');

            $table->unsignedInteger('resulting_tenant_id');

            $table->string('reconciled_by', 100)->nullable();

            $table->text('reason')->nullable();

            $table->json('snapshot')->nullable();

            $table->timestamps();

            $table->index('batch_id');

            $table->index('duplicate_tenancy_id');

            $table->index('canonical_tenancy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pms_tenancy_reconciliations');

        Schema::table('pms_tenancies', function (Blueprint $table) {
            $table->dropIndex('pms_tenancies_superseded_by_index');

            $table->dropColumn([
                'superseded_by_tenancy_id',
                'reconciled_at',
            ]);
        });
    }
};
