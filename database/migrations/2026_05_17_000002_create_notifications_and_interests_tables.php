<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('action_url')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('investor_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('startup_id')->constrained()->cascadeOnDelete();
            $table->text('message')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'startup_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_interests');
        Schema::dropIfExists('portal_notifications');
    }
};
