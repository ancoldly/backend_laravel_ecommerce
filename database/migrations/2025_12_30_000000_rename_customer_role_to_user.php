<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Databases created before this change only accept 'admin' and 'customer',
 * while the application uses 'admin' and 'user'.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'customer', 'user') NOT NULL DEFAULT 'user'");
        DB::table('users')->where('role', 'customer')->update(['role' => 'user']);
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
    }

    public function down(): void
    {
        // The original create_users_table migration now uses the same values.
    }
};
