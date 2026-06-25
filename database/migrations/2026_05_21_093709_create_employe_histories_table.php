<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employe_histories', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id',300);
            $table->string('designation_id',300);
            $table->string('branch_id',200);
            $table->string('zone_id',200);
            $table->string('start_date',200);
            $table->string('end_date',200);
            $table->string('is_current',200);
            $table->string('photo',255)->nullable();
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
        Schema::dropIfExists('employe_histories');
    }
}
