<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->unsignedBigInteger('section_id')->after('id');
        $table->unsignedBigInteger('category_id')->after('section_id');
        $table->unsignedBigInteger('subcategory_id')->after('category_id');

        // Optional: add foreign keys if you want
        $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropForeign(['section_id']);
        $table->dropForeign(['category_id']);
        $table->dropForeign(['subcategory_id']);

        $table->dropColumn(['section_id', 'category_id', 'subcategory_id']);
    });
}

};
