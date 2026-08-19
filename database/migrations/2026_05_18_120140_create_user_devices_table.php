<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_devices', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('device_id')
                ->nullable();

            $table->string('device_name')
                ->nullable();

            $table->string('platform')
                ->nullable();

            $table->string('ip_address')
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            $table->timestamp('last_login_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};
