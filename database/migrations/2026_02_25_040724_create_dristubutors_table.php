<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDristubutorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dristubutors', function (Blueprint $table) {
            $table->id();
            $table->string('name',300);
            $table->string('slug',255);
            $table->string('image',255)->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('details',10000);
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('dristubutors');
    }
}
