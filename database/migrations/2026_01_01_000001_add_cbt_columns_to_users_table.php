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
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('ip_address', 45)->default('127.0.0.1')->after('id');
            $table->string('username', 100)->nullable()->unique()->after('ip_address');
            $table->string('activation_selector', 255)->nullable()->unique();
            $table->string('activation_code', 255)->nullable();
            $table->string('forgotten_password_selector', 255)->nullable()->unique();
            $table->string('forgotten_password_code', 255)->nullable();
            $table->unsignedInteger('forgotten_password_time')->nullable();
            $table->string('remember_selector', 255)->nullable()->unique();
            $table->string('remember_code', 255)->nullable();
            $table->unsignedInteger('created_on')->nullable();
            $table->unsignedInteger('last_login')->nullable();
            $table->unsignedTinyInteger('active')->default(1);
            $table->string('first_name', 50)->nullable();
            $table->string('last_name', 50)->nullable();
            $table->string('company', 100)->nullable();
            $table->string('phone', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'ip_address',
                'username',
                'activation_selector',
                'activation_code',
                'forgotten_password_selector',
                'forgotten_password_code',
                'forgotten_password_time',
                'remember_selector',
                'remember_code',
                'created_on',
                'last_login',
                'active',
                'first_name',
                'last_name',
                'company',
                'phone',
            ]);
        });
    }
};
