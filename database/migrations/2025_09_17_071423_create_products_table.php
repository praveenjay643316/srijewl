<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->decimal('price', 10, 2);
    $table->decimal('weight', 8, 2)->nullable();
    $table->unsignedBigInteger('type_id')->nullable(); // remove ->after()
    $table->string('image')->nullable();
    $table->unsignedBigInteger('subcategory_id');
    $table->timestamps();

    $table->foreign('type_id')->references('id')->on('types')->onDelete('set null');
    $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
