<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up(): void
{
    Schema::table('pms_statements', function (Blueprint $table) {
        $table->foreignId('pms_tenancy_id')
            ->nullable()
            ->after('pms_tenant_id')
            ->constrained('pms_tenancies')
            ->nullOnDelete();
    });
}

    public function down(): void
    {
        Schema::table('pms_statements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pms_tenancy_id');
        });
    }

};
