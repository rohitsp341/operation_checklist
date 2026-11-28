<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGreythrEmployeeDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('greythr_employee_documents')) {
            Schema::create('greythr_employee_documents', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('employee_id')->index();
                $table->string('employee_no', 50)->nullable()->index();
                $table->integer('category_id')->nullable();
                $table->string('document_id', 100)->index();
                $table->string('file_id', 100)->unique();
                $table->string('file_name', 255)->nullable();
                $table->dateTime('file_created_date')->nullable();
                $table->string('local_path', 255)->nullable();
                $table->bigInteger('file_size_bytes')->nullable();
                $table->string('download_status', 50)->default('pending'); // 'pending', 'downloaded', 'failed'
                $table->dateTime('downloaded_at')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('greythr_employee_documents');
    }
}
