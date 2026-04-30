<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->text('description');
            $table->text('features');
            $table->string('target_audience');
            $table->string('price');
            $table->text('usp')->nullable();
            $table->enum('tone', ['professional', 'casual', 'luxury', 'energetic', 'minimalist'])
                  ->default('professional');
            $table->longText('generated_html');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_pages');
    }
};
