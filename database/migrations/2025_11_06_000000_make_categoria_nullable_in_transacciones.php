<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('transacciones')) {
            return;
        }

        // Try to drop existing foreign key if present, then modify column to be nullable and re-create FK with ON DELETE SET NULL
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `transacciones_categoria_id_foreign`');
        } catch (\Throwable $e) {
            // ignore if FK does not exist
        }

        // Modify column to allow NULL (MySQL syntax)
        try {
            DB::statement('ALTER TABLE `transacciones` MODIFY `categoria_id` BIGINT UNSIGNED NULL');
        } catch (\Throwable $e) {
            // ignore errors
        }

        // Recreate FK (if categorias table exists)
        if (Schema::hasTable('categorias')) {
            try {
                DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `transacciones_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`) ON DELETE SET NULL');
            } catch (\Throwable $e) {
                // ignore if cannot add
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('transacciones')) {
            return;
        }

        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `transacciones_categoria_id_foreign`');
        } catch (\Throwable $e) {
        }

        try {
            DB::statement('ALTER TABLE `transacciones` MODIFY `categoria_id` BIGINT UNSIGNED NOT NULL');
        } catch (\Throwable $e) {
        }

        if (Schema::hasTable('categorias')) {
            try {
                DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `transacciones_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`)');
            } catch (\Throwable $e) {
            }
        }
    }
};
