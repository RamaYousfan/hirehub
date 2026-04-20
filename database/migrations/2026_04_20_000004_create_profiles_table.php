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
  Schema::create('profiles', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

    $table->text('bio')->nullable();
    $table->decimal('hourly_rate', 10, 2)->nullable();
    $table->string('phone')->nullable();
    $table->string('avatar')->nullable();

    $table->enum('availability', ['available', 'busy', 'unavailable'])->default('available');

    $table->json('portfolio_links')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
