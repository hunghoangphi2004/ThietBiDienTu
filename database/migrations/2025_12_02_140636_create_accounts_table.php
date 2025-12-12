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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('fullname');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('token', 255)->nullable();
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('status')->nullable();

            $table->unsignedBigInteger('created_by_account_id')->nullable();
            $table->timestamp('created_by_created_at')->nullable();

            $table->unsignedBigInteger('deleted_by_account_id')->nullable();
            $table->timestamp('deleted_by_deleted_at')->nullable();

            $table->json('updated_by')->nullable();
            $table->boolean('deleted')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
