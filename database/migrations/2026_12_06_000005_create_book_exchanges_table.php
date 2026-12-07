<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_exchanges', function (Blueprint $table) {
            $table->id();
            $table->string('exchange_number', 20)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('offered_title');
            $table->string('offered_author');
            $table->string('offered_condition', 30); // nuevo | bueno | regular
            $table->foreignId('requested_book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->string('status', 30)->default('solicitado'); // solicitado | libro_recibido | completado | cancelado
            $table->text('admin_notes')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_exchanges');
    }
};