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
        if (!Schema::hasTable('create_news')) { // Check if table exists
            Schema::create('create_news', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('language');
                $table->enum('category', ['Auto', 'Brand Story', 'Business', 'Entertainment', 'Events', 'Health', 'Politics', 'Sports'])->default('Auto');
                $table->string('author');
                $table->enum('type', ['Image', 'Video', 'Text'])->default('Image');
                $table->string('title');
                $table->string('description');
                $table->string('video_url');
                $table->string('source');
                $table->timestamp('schedule_date_time');
                $table->decimal('location_latitude', 10, 7);
                $table->decimal('location_longitude', 10, 7);
                $table->string('created_by');
                $table->string('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    { 
        if (Schema::hasTable('create_news')) {
        Schema::dropIfExists('create_news');
    }
}
};
