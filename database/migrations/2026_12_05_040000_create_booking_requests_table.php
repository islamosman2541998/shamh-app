<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->default('general'); // general | bride
            $table->string('name', 80);
            $table->string('phone', 20);
            $table->json('services')->nullable();           // [{id, name:{ar,en}}] snapshot
            $table->string('day', 40)->nullable();
            $table->string('time', 40)->nullable();
            $table->date('wedding_date')->nullable();
            $table->string('guests', 40)->nullable();
            $table->json('extras')->nullable();
            $table->text('notes')->nullable();
            $table->string('locale', 2)->default('ar');
            $table->string('source_page', 20)->nullable();
            $table->string('status', 12)->default('new');   // new | contacted | booked | cancelled
            $table->text('admin_note')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index(['type', 'created_at']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
