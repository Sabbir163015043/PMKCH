<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('cat_id')->nullable();
            $table->string('title',200);
            $table->string('slug',200);
            $table->string('short_description',1000)->nullable();
            $table->text('details',5000);
            $table->string('post_date',200);
            $table->string('post_time',200);
            $table->string('image');
            $table->string('meta_keyword',1000)->nullable();
            $table->text('meta_description',5000)->nullable();
            $table->integer('user_id');
            $table->integer('status')->default('1');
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
        Schema::dropIfExists('posts');
    }
}
