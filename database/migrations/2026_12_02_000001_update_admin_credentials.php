<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $hashedPassword = Hash::make('mbauniform123');

        $existingNew = DB::table('users')->where('email', 'admin@mbauniform.test')->first();
        if ($existingNew) {
            DB::table('users')
                ->where('id', $existingNew->id)
                ->update([
                    'password' => $hashedPassword,
                    'email_verified_at' => $existingNew->email_verified_at ?? $now,
                    'updated_at' => $now,
                ]);

            return;
        }

        $existingOld = DB::table('users')->where('email', 'admin@triwear.test')->first();
        if ($existingOld) {
            DB::table('users')
                ->where('id', $existingOld->id)
                ->update([
                    'email' => 'admin@mbauniform.test',
                    'password' => $hashedPassword,
                    'email_verified_at' => $existingOld->email_verified_at ?? $now,
                    'updated_at' => $now,
                ]);

            return;
        }

        DB::table('users')->insert([
            'name' => 'MBAUNIFORM Admin',
            'email' => 'admin@mbauniform.test',
            'password' => $hashedPassword,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        // Intentionally left empty so credentials are not reverted automatically.
    }
};
