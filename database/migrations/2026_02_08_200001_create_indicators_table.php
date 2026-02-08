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
        Schema::create('indicators', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('title', 255);
            $table->decimal('value', 20, 4);
            $table->string('unit', 50);
            $table->integer('year');
            $table->decimal('trend', 10, 4)->nullable();
            $table->boolean('is_higher_better')->default(true);
            $table->text('description')->nullable();
            $table->string('image_path', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'year']);
            $table->index('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicators');
    }
};
