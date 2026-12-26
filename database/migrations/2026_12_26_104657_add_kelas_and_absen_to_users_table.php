<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'kelas')) {
                $table->string('kelas')->nullable();
            }

            if (! Schema::hasColumn('users', 'absen')) {
                $table->string('absen')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(
                ['kelas', 'absen'],
                fn (string $col) => Schema::hasColumn('users', $col)
            );

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
