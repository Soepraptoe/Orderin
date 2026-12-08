<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Clear legacy customer accounts while leaving their order records intact.
        DB::table('users')->where('role', 'pembeli')->delete();
    }

    public function down(): void
    {
        throw new RuntimeException('Deleted customer accounts cannot be restored; restore them from a database backup.');
    }
};
