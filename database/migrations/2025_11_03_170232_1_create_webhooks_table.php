<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url');
            $table->json('events'); // ["order.created", "order.updated", "payment.completed"]
            $table->string('secret')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('max_retries')->default(3);
            $table->integer('timeout')->default(30); // seconds
            $table->json('headers')->nullable(); // Custom headers
            $table->text('description')->nullable();
            $table->timestamp('last_triggered_at')->nullable();
            $table->timestamps();

            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhooks');
    }
};
