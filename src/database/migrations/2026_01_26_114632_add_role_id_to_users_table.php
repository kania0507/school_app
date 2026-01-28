<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('role_id')
              ->nullable()
              ->constrained('roles')
              ->after('password');
    });

    // migracja danych
    DB::table('users')->update([
        'role_id' => DB::raw("
            (SELECT id FROM roles WHERE roles.name = users.role)
        ")
    ]);

    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('role')->default('student');
    });

    DB::table('users')->update([
        'role' => DB::raw("
            (SELECT name FROM roles WHERE roles.id = users.role_id)
        ")
    ]);

    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('role_id');
    });
}
};
