<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Table to store bot users
        Schema::create('bot_users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('telegram_id')->unique();
            $table->string('first_name')->nullable();
            $table->string('username')->nullable();
            $table->timestamp('last_interaction')->nullable();
            $table->timestamps();
        });

        // Table to store all updates from Telegram
        Schema::create('bot_updates', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('update_id')->unique();
            $table->json('update_data');
            $table->timestamps();
        });

        // Table to store message logs
        Schema::create('bot_messages', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('chat_id');
            $table->text('user_message');
            $table->text('bot_response');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bot_messages');
        Schema::dropIfExists('bot_updates');
        Schema::dropIfExists('bot_users');
    }
};