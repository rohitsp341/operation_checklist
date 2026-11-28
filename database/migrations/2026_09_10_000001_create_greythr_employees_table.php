<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGreythrEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('greythr_employees')) {
            Schema::create('greythr_employees', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('employee_id')->unique();
                $table->string('employee_no', 50)->nullable()->index();
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->date('date_of_join')->nullable();
                $table->date('leaving_date')->nullable();
                $table->date('original_hire_date')->nullable();
                $table->boolean('left_org')->default(false);
                $table->dateTime('last_modified')->nullable();
                $table->integer('status')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender', 10)->nullable();
                $table->integer('probation_period')->nullable();
                $table->string('personal_email2')->nullable();
                $table->string('personal_email3')->nullable();
                $table->string('mobile', 50)->nullable();
                $table->json('raw_data')->nullable();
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
        Schema::dropIfExists('greythr_employees');
    }
}
