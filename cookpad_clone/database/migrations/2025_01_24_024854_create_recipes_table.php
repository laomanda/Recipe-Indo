<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(){
    if(!Schema::hasTable('recipes')) {

        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('ingredients');
            $table->text('method');
            $table->text('tips')->nullable();
            $table->integer('energy')->nullable();
            $table->integer('carbohydrate')->nullable();
            $table->integer('protein')->nullable();
            $table->string('thumbnail')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }
}
    public function down(): void {
        Schema::dropIfExists('recipes');
    }
};
