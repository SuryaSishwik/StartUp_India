<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('founder')->after('password')->index();
            }
        });

        DB::table('users')->where('is_admin', true)->update(['role' => 'admin']);

        Schema::table('startups', function (Blueprint $table) {
            if (! Schema::hasColumn('startups', 'founder_user_id')) {
                $table->foreignId('founder_user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            if (Schema::hasColumn('startups', 'founder_user_id')) {
                $table->dropConstrainedForeignId('founder_user_id');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
