<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('cart_item_key')->index(); // e.g. "track-5-2"
            $table->string('item_type');              // track | sfx
            $table->unsignedBigInteger('item_id');
            $table->foreignId('sound_license_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('artist')->nullable();
            $table->string('cover_url')->nullable();
            $table->string('license_name')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'cart_item_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
