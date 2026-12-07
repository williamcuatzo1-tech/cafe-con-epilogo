<?php

use App\Models\Book;
use App\Models\Coffee;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('product_type');
            $table->unsignedBigInteger('product_id');
            $table->string('product_name');
            $table->integer('change');
            $table->integer('stock_after');
            $table->string('reason', 40);
            $table->string('reference', 30)->nullable();
            $table->string('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['product_type', 'product_id']);
        });

        $now = now();
        foreach (DB::table('books')->get() as $b) {
            DB::table('stock_movements')->insert([
                'product_type' => Book::class, 'product_id' => $b->id, 'product_name' => $b->title,
                'change' => (int) $b->stock, 'stock_after' => (int) $b->stock,
                'reason' => 'inventario_inicial', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        foreach (DB::table('coffees')->get() as $c) {
            DB::table('stock_movements')->insert([
                'product_type' => Coffee::class, 'product_id' => $c->id, 'product_name' => $c->name,
                'change' => (int) $c->stock, 'stock_after' => (int) $c->stock,
                'reason' => 'inventario_inicial', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};