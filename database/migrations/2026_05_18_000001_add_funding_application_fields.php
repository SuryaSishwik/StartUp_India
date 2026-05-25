<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('startups', function (Blueprint $table) {
            if (! Schema::hasColumn('startups', 'minimum_investment')) {
                $table->decimal('minimum_investment', 15, 2)->default(0)->after('funding_amount');
            }

            if (! Schema::hasColumn('startups', 'equity_offered')) {
                $table->decimal('equity_offered', 5, 2)->nullable()->after('minimum_investment');
            }

            if (! Schema::hasColumn('startups', 'pitch_summary')) {
                $table->text('pitch_summary')->nullable()->after('equity_offered');
            }

            if (! Schema::hasColumn('startups', 'use_of_funds')) {
                $table->text('use_of_funds')->nullable()->after('pitch_summary');
            }
        });

        Schema::table('investor_interests', function (Blueprint $table) {
            if (! Schema::hasColumn('investor_interests', 'committed_amount')) {
                $table->decimal('committed_amount', 15, 2)->default(0)->after('startup_id');
            }

            if (! Schema::hasColumn('investor_interests', 'status')) {
                $table->string('status')->default('pledged')->after('committed_amount')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('investor_interests', function (Blueprint $table) {
            foreach (['committed_amount', 'status'] as $column) {
                if (Schema::hasColumn('investor_interests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('startups', function (Blueprint $table) {
            foreach (['minimum_investment', 'equity_offered', 'pitch_summary', 'use_of_funds'] as $column) {
                if (Schema::hasColumn('startups', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
