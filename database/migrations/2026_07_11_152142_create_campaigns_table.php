<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('subject');

            $table->longText('body');

            $table->unsignedInteger('interval_minutes')->default(5);

            $table->enum('status', [
                'draft',
                'ready',
                'running',
                'paused',
                'completed',
                'cancelled',
            ])->default('draft');

            $table->unsignedInteger('current_recipient_index')->default(0);

            $table->unsignedInteger('total_recipients')->default(0);

            $table->unsignedInteger('sent_count')->default(0);

            $table->unsignedInteger('failed_count')->default(0);

            $table->timestamp('next_send_at')->nullable();

            $table->timestamp('started_at')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};