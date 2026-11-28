<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterDesignationLeaveMappingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('master_designation_leave_mapping')) {
            Schema::create('master_designation_leave_mapping', function (Blueprint $table) {
                $table->id();
                $table->integer('client_id')->nullable();
                $table->integer('designation_id');
                $table->decimal('al_leaves', 8, 2)->default(0.00)->comment('Annual Leave (AL)');
                $table->decimal('cl_leaves', 8, 2)->default(0.00)->comment('Casual Leave (CL)');
                $table->decimal('compoff_leaves', 8, 2)->default(0.00)->comment('Comp Off (COMPOFF)');
                $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Inactive');
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
                $table->timestamps();

                $table->index(['designation_id', 'status'], 'idx_desig_leave_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_designation_leave_mapping');
    }
}
