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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('category_id')->unsigned();
            $table->foreign('category_id')->references('id')->on('service_categories')->onDelete('set null');
            $table->string('name');       // Tên dịch vụ
            $table->string('slug')->unique();       // Tên dịch vụ
            $table->text('image')->nullable();       // Tên dịch vụ
            $table->text('description')->nullable(); // Mô tả
            $table->decimal('price', 10, 2)->default(0); // Giá
            $table->boolean('active')->default(true);   // Trạng thái
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
