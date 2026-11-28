<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGreythrEmployeePhotosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('greythr_employee_photos', function (Blueprint $table) {
            $table->id();
            $table->string('employee_no', 50)->unique()->index();
            $table->string('employee_name', 255)->nullable();
            $table->string('photo_status', 50)->default('available'); // 'available' or 'not_available'
            $table->string('photo_path', 255)->nullable(); // relative path like 'assets/graythr_photos/5018.jpg'
            $table->string('file_name', 100)->nullable(); // e.g. '5018.jpg'
            $table->string('photo_size', 20)->default('large');
            $table->string('raw_key', 255)->nullable(); // e.g. 'Aadesh Hiralal Sonar[5018]'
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
        Schema::dropIfExists('greythr_employee_photos');
    }
}
