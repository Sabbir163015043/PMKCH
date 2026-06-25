<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderManagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_manages', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',300);
            $table->string('product_id',300);
            $table->string('qty')->nullable();
            $table->string('total_price')->nullable();
            $table->text('note',10000)->nullable();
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
        Schema::dropIfExists('order_manages');
    }
}
