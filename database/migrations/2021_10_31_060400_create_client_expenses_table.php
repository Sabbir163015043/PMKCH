<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('client_id');
            $table->integer('deposit_id');
            $table->double('expense_amount', 14,2)->default(0);
            $table->date('expense_date');
            $table->string('identity_key', 50)->nullable();
            $table->string('remark')->nullable();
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
        Schema::dropIfExists('client_expenses');
    }
}
