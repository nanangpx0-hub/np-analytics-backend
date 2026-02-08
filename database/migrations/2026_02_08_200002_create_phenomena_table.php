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
        Schema::create('phenomena', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('indicator_id')
                ->constrained('indicators')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('title', 255);
            $table->text('description');
            $table->enum('impact', ['positive', 'negative', 'neutral'])->default('neutral');
            $table->string('source', 255)->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('indicator_id');
            $table->index('impact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phenomena');
    }
};
