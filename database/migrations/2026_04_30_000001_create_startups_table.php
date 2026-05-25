<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('founder_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('recognition_id')->nullable()->unique();
            $table->string('sector')->index();
            $table->string('state')->index();
            $table->string('city')->nullable();
            $table->decimal('funding_amount', 15, 2)->default(0);
            $table->enum('status', ['Draft', 'Under Review', 'Pending', 'Approved', 'Rejected'])->default('Pending')->index();
            $table->date('application_date')->nullable();
            $table->date('approval_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startups');
    }
};
