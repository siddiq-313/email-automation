<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {

            $table->id();

            $table->foreignId('campaign_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('recipient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('sender_email_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->enum('status', [
                'success',
                'failed'
            ]);

            $table->text('error')->nullable();

            $table->timestamp('sent_at');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};