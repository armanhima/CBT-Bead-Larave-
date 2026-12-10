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
        Schema::create('groups', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 20)->unique();
            $table->string('description', 100);
        });

        Schema::create('users_groups', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('group_id');
            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnDelete();
            $table->unique(['user_id', 'group_id'], 'uc_users_groups');
        });

        Schema::create('login_attempts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ip_address', 45);
            $table->string('login', 100);
            $table->unsignedInteger('time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('users_groups');
        Schema::dropIfExists('groups');
    }
};
