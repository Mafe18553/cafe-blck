<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasRoleId = Schema::hasColumn('users', 'role_id');
        $hasActivo = Schema::hasColumn('users', 'activo');
        $hasUltimoAcceso = Schema::hasColumn('users', 'ultimo_acceso');

        Schema::table('users', function (Blueprint $table) use ($hasRoleId, $hasActivo, $hasUltimoAcceso) {
            if (! $hasRoleId) {
                $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            }

            if (! $hasActivo) {
                $table->boolean('activo')->default(true);
            }

            if (! $hasUltimoAcceso) {
                $table->timestamp('ultimo_acceso')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role_id')) {
                $table->dropConstrainedForeignId('role_id');
            }

            if (Schema::hasColumn('users', 'activo')) {
                $table->dropColumn('activo');
            }

            if (Schema::hasColumn('users', 'ultimo_acceso')) {
                $table->dropColumn('ultimo_acceso');
            }
        });
    }
};
