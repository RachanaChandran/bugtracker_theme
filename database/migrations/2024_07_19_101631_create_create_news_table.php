<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('create_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->enum('language',['English','Hindi','Marathi'])->default('English');
            $table->enum('category',['Auto','Brand Story','Business','Entertainment','Events','Health','Politics','Sports'])->default('Auto');
            $table->enum('author',['Abhishek Das','Ayesha Abid','Chaitali Sethi','Diksha Dubey','Prof. Himanshu Rai','V. Nichita','Supreet Kaur','Swati Badhan'])->default('Abhishek Das');
            $table->integer('minutes_to_read');
            $table->string('title');
            $table->string('description');
            $table->string('created_by');
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('create_news');
    }
};
