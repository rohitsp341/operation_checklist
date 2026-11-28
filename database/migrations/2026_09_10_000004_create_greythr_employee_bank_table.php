<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGreythrEmployeeBankTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('greythr_employee_bank')) {
            Schema::create('greythr_employee_bank', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('employee_id')->unique();
                $table->string('employee_no', 50)->nullable()->index();
                $table->string('bank_account_number', 100)->nullable();
                $table->integer('account_type')->nullable();
                $table->string('bank_name', 100)->nullable();
                $table->string('bank_branch', 100)->nullable();
                $table->string('branch_code', 50)->nullable();
                $table->integer('salary_payment_mode')->nullable();
                $table->string('dd_payable_at', 255)->nullable();
                $table->string('name_as_per_bank', 255)->nullable();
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
        Schema::dropIfExists('greythr_employee_bank');
    }
}
