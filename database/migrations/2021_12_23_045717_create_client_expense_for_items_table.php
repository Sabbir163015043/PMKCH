<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientExpenseForItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_expense_for_items', function (Blueprint $table) {
            $table->id();
            $table->integer('client_id');
            $table->string('item', 100)->nullable();
            $table->string('size', 100)->nullable();
            $table->string('color', 100)->nullable();
            $table->double('quantity', 14,2)->default(0);
            $table->double('price', 14,2)->default(0);
            $table->date('expense_date');
            $table->string('identity_key', 50)->nullable();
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
        Schema::dropIfExists('client_expense_for_items');
    }
}
