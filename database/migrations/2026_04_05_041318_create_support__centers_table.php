<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupportCentersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('support__centers', function (Blueprint $table) {
            $table->id();
            $table->string('date',100)->nullable();
            $table->integer('user_id')->nullable();
            $table->text('details',10000);
            $table->string('file',255)->nullable();
            $table->string('url',500)->nullable();
            $table->string('person',100)->nullable();
            $table->string('mobile_number',100)->nullable();
            $table->integer('privacy')->nullable();
            $table->integer('priority')->nullable();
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
        Schema::dropIfExists('support__centers');
    }
}
