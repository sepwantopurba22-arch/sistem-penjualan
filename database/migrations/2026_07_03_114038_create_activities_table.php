<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // create, update, delete
            $table->string('model'); // nama class model
            $table->string('model_id')->nullable(); // ID record
            $table->string('label')->nullable(); // deskripsi singkat (nama produk, dll)
            $table->json('old_data')->nullable(); // data sebelum
            $table->json('new_data')->nullable(); // data sesudah
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('model');
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
