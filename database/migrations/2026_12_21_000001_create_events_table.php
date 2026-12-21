<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->index()->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->timestamp('starts_at')->index();
            $table->string('location')->nullable();
            $table->boolean('is_online')->default(false);
            $table->json('needs');
            $table->text('fund_plan')->nullable();
            $table->string('organizer_name');
            $table->string('city');
            $table->string('whatsapp_number');
            $table->boolean('contact_consent')->default(false);
            $table->string('evidence_type');
            $table->string('evidence_path')->nullable();
            $table->string('evidence_url')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
