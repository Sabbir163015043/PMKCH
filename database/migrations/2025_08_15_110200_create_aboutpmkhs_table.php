<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutpmkhsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aboutpmkhs', function (Blueprint $table) {
            $table->id();
            $table->string('title',500);
            $table->string('slug',500);
            $table->string('mission',1000);
            $table->string('vision',1000);
            $table->string('image',255)->nullable();
            $table->string('image_2',255)->nullable();
            $table->text('details',10000);
            $table->string('t_department',500);
            $table->string('t_doctors',500);            
            $table->string('t_nurse',500);
            $table->string('t_patient',500);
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
        Schema::dropIfExists('aboutpmkhs');
    }
}
