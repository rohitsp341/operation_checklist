<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulkPfUanEsiTempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bulk_pf_uan_esi_temp', function (Blueprint $table) {
            $table->id();
            $table->string('batch_id', 64)->index();
            $table->unsignedBigInteger('client_id')->nullable()->index();
            $table->string('upload_type', 50)->index(); // 'PF', 'UAN', 'ESI', 'PF_UAN'
            $table->string('file_name', 255)->nullable();
            $table->string('temp_file_path', 255)->nullable();
            $table->string('emp_code', 100)->index();
            $table->string('employee_name', 255)->nullable();
            $table->string('pf_number', 100)->nullable();
            $table->string('uan_number', 100)->nullable();
            $table->string('esi_number', 100)->nullable();
            $table->string('current_pf_number', 100)->nullable();
            $table->string('current_uan_number', 100)->nullable();
            $table->string('current_esi_number', 100)->nullable();
            $table->string('uploaded_by', 255)->nullable();
            $table->dateTime('uploaded_at')->nullable();
            $table->string('status', 50)->default('Pending')->index(); // 'Pending', 'Updated', 'Failed - Emp Not Found', etc.
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bulk_pf_uan_esi_temp');
    }
}
