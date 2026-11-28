<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMapZonalOutletManagerLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('map_zonal_outlet_manager_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tab_type', 50); // 'Staff Approval Mapping', 'Head Approval Mapping', 'Assign Office Staff'
            $table->integer('level')->nullable(); // 1, 3, 4, 5
            $table->string('action_type', 20); // 'INSERT', 'EDIT', 'DELETE'
            $table->unsignedBigInteger('record_id')->nullable();
            
            // Manager / Head details
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->string('manager_emp_code', 100)->nullable();
            $table->string('manager_name', 255)->nullable();
            $table->string('manager_designation', 255)->nullable();

            // Staff details (for Tab 3 Office Staff)
            $table->text('staff_id')->nullable();
            $table->text('staff_emp_code')->nullable();
            $table->text('staff_name')->nullable();
            $table->text('staff_designation')->nullable();

            // Mapped scopes
            $table->text('department_id')->nullable();
            $table->text('department_names')->nullable();
            $table->text('division_id')->nullable();
            $table->text('division_names')->nullable();
            $table->text('designation_id')->nullable();
            $table->text('designation_names')->nullable();

            // Tabs / Permissions
            $table->text('tab_to_approve')->nullable();

            // Before / After snapshots
            $table->longText('old_values')->nullable();
            $table->longText('new_values')->nullable();
            $table->text('remarks')->nullable();

            // Who performed the action
            $table->unsignedBigInteger('action_by_id')->nullable();
            $table->string('action_by_emp_code', 100)->nullable();
            $table->string('action_by_name', 255)->nullable();
            $table->string('action_by_role', 100)->nullable();
            $table->string('ip_address', 50)->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('map_zonal_outlet_manager_logs');
    }
}
