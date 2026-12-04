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
    public function up()
    {
        Schema::table('pms_tenants', function (Blueprint $table) {
            $table->unsignedInteger('consolidated_into_tenant_id')->nullable()->index();
            $table->timestamp('consolidated_at')->nullable();            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pms_tenants', function (Blueprint $table) {
            $table->dropColumn([
                'consolidated_into_tenant_id',
                'consolidated_at',
            ]);            
        });
    }
};
