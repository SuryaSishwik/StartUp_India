<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            if (! Schema::hasColumn('startups', 'founder_name')) {
                $table->string('founder_name')->nullable()->after('name');
            }

            if (! Schema::hasColumn('startups', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('founder_name');
            }

            if (! Schema::hasColumn('startups', 'recognition_id')) {
                $table->string('recognition_id')->nullable()->unique()->after('contact_email');
            }

            if (! Schema::hasColumn('startups', 'city')) {
                $table->string('city')->nullable()->after('state');
            }

            if (! Schema::hasColumn('startups', 'application_date')) {
                $table->date('application_date')->nullable()->after('status');
            }

            if (! Schema::hasColumn('startups', 'approval_date')) {
                $table->date('approval_date')->nullable()->after('application_date');
            }

            if (! Schema::hasColumn('startups', 'notes')) {
                $table->text('notes')->nullable()->after('approval_date');
            }

            if (! Schema::hasColumn('startups', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            foreach (['founder_name', 'contact_email', 'recognition_id', 'city', 'application_date', 'approval_date', 'notes', 'deleted_at'] as $column) {
                if (Schema::hasColumn('startups', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
