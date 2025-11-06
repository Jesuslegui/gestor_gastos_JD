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

        // Drop known foreign keys if they exist (names can vary between setups)
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `fk_trans_categoria`');
        } catch (\Throwable $e) {
            // ignore
        }
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `fk_trans_cuenta`');
        } catch (\Throwable $e) {
            // ignore
        }
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `transacciones_categoria_id_foreign`');
        } catch (\Throwable $e) {
        }
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `transacciones_cuenta_id_foreign`');
        } catch (\Throwable $e) {
        }

        // Make categoria_id nullable (if not already)
        try {
            DB::statement('ALTER TABLE `transacciones` MODIFY `categoria_id` BIGINT UNSIGNED NULL');
        } catch (\Throwable $e) {
            // ignore
        }

        // Recreate foreign keys with desired ON DELETE actions
        // cuenta_id -> ON DELETE CASCADE (deleting an account removes its transactions)
        // categoria_id -> ON DELETE SET NULL (deleting a category keeps transactions but nulls category)
        try {
            DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `fk_trans_cuenta` FOREIGN KEY (`cuenta_id`) REFERENCES `cuentas`(`id`) ON DELETE CASCADE');
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `fk_trans_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`) ON DELETE SET NULL');
        } catch (\Throwable $e) {
            // ignore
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
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `fk_trans_categoria`');
        } catch (\Throwable $e) {
        }
        try {
            DB::statement('ALTER TABLE `transacciones` DROP FOREIGN KEY `fk_trans_cuenta`');
        } catch (\Throwable $e) {
        }

        // Recreate original constraints without ON DELETE actions (may fail if names differ)
        try {
            DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `transacciones_cuenta_id_foreign` FOREIGN KEY (`cuenta_id`) REFERENCES `cuentas`(`id`)');
        } catch (\Throwable $e) {
        }
        try {
            DB::statement('ALTER TABLE `transacciones` ADD CONSTRAINT `transacciones_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`)');
        } catch (\Throwable $e) {
        }
    }
};
