<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deleted_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_type', 50);              // "products" or "users"
            $table->unsignedBigInteger('original_id');
            $table->string('name');
            $table->json('data');                         // full copy of the deleted row
            $table->unsignedBigInteger('deleted_by')->nullable(); // admin who deleted it
            $table->timestamp('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deleted_items');
    }
};
