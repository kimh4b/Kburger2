<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('slides', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->string('button_text')->default('Order Now');
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
