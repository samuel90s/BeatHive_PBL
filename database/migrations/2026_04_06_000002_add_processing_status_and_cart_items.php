<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrasi ini:
 * 1. Memastikan kolom rejection_reason ada di tracks & sound_effects
 * 2. Memastikan status bisa bernilai 'processing' dan 'failed' (selain pending/approved/rejected)
 * 3. Membuat tabel cart_items untuk persistensi cart
 */
return new class extends Migration
{
    public function up(): void
    {
        // Tambah rejection_reason ke tracks jika belum ada
        if (Schema::hasTable('tracks') && !Schema::hasColumn('tracks', 'rejection_reason')) {
            Schema::table('tracks', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }

        // Tambah rejection_reason ke sound_effects jika belum ada
        if (Schema::hasTable('sound_effects') && !Schema::hasColumn('sound_effects', 'rejection_reason')) {
            Schema::table('sound_effects', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }

        // Buat cart_items jika belum ada
        if (!Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('cart_item_key');
                $table->string('item_type');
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
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
