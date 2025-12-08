<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->boolean('notif_email')->default(true);
            $table->boolean('notif_sms')->default(false);
            $table->boolean('notif_status_updates')->default(true);

            $table->string('theme')->default('light');

            $table->boolean('allow_location')->default(true);
            $table->boolean('allow_analytics')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
