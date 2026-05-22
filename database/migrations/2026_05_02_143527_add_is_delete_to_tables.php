<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('is_delete')
                  ->default(0)
                  ->comment('0=Not Deleted, 1=Deleted')
                  ->after('role');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->tinyInteger('is_delete')
                  ->default(0)
                  ->comment('0=Not Deleted, 1=Deleted')
                  ->after('permissions');
        });

        Schema::table('visitor_passes', function (Blueprint $table) {
            $table->tinyInteger('is_delete')
                  ->default(0)
                  ->comment('0=Not Deleted, 1=Deleted')
                  ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_delete');
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('is_delete');
        });

        Schema::table('visitor_passes', function (Blueprint $table) {
            $table->dropColumn('is_delete');
        });
    }
};