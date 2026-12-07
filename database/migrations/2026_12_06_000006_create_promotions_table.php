<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('promocion'); // promocion | evento
            $table->string('title');
            $table->string('kicker', 100)->nullable();       // texto pequeño arriba del título
            $table->string('highlight', 60)->nullable();     // "2x1", "Desde $40", "Entrada libre"
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->dateTime('event_at')->nullable();
            $table->string('location', 150)->nullable();
            $table->string('button_text', 40)->nullable();
            $table->string('button_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};