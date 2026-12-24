<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The sample documents seeded so far are the ones
     * without a file, because uploads always have one.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false);
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->boolean('is_sample')->default(false);
        });

        DB::table('users')->where('email', 'sofia.ramirez@alumnos.academiacolibri.edu.ni')->update(['is_demo' => true]);
        DB::table('documents')->whereNull('file_path')->update(['is_sample' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('is_sample');
        });
    }
};
