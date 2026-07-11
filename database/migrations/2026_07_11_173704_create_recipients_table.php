<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipients', function (Blueprint $table) {

            $table->id();

            $table->foreignId('campaign_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('sender_email_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('email');

            $table->enum('status', [
                'pending',
                'processing',
                'sent',
                'failed',
            ])->default('pending');

            $table->unsignedTinyInteger('attempts')->default(0);

            $table->timestamp('last_attempt_at')->nullable();

            $table->timestamp('sent_at')->nullable();

            $table->text('error')->nullable();

            $table->timestamps();

            $table->unique([
                'campaign_id',
                'email'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipients');
    }
};