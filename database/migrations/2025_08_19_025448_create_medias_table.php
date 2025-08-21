<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('medias', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // original file name
        $table->string('path'); // storage path
        $table->string('mime_type'); // image/jpeg, video/mp4 etc.
        $table->unsignedBigInteger('size')->nullable(); // in bytes
        $table->enum('type', ['image', 'video']); // distinguish file type
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // uploaded by user
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
