<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comic_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->integer('page_number');
            $table->timestamps();
            
            $table->unique(['chapter_id', 'page_number']);
            $table->index(['chapter_id', 'page_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('comic_pages');
    }
};