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
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('agent_id');
            $table->string('property_type');
            $table->json('price'); // Store pricing details as JSON
            $table->text('description');
            $table->json('images'); // Store image URLs as JSON array
            $table->string('state');
            $table->string('lga');
            $table->string('area');
            $table->boolean('available')->default(false);
            $table->string('contact');
            $table->boolean('approved')->default(false);
            $table->foreignId('agent_user_id')->constrained('agents')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};