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
        Schema::create('pms_tenancies', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->foreignId('pms_tenant_id')
                ->constrained('pms_tenants')
                ->cascadeOnDelete();

            $table->foreignId('pms_property_id')
                ->constrained('pms_properties')
                ->cascadeOnDelete();

            $table->foreignId('pms_unit_id')
                ->constrained('pms_units')
                ->cascadeOnDelete();

            $table->date('start_date');

            $table->date('end_date')->nullable();

            $table->decimal('monthly_rent', 12, 2)->default(0);

            $table->decimal('deposit', 12, 2)->default(0);

            // 1 = Active, 0 = Vacated, 2 = Closed
            $table->unsignedTinyInteger('status')->default(1);

            $table->timestamps();

            $table->index(['pms_tenant_id', 'status']);
            $table->index(['pms_unit_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pms_tenancies');
    }
};
