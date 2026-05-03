<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->string('dept_id', 10)->primary();
            $table->string('dept_name', 100)->unique();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('firstname', 50);
            $table->string('lastname', 50);
            $table->string('email', 100)->unique();
            $table->string('role', 100);
            $table->string('dept_id', 10);

            $table->foreign('dept_id')
                ->references('dept_id')
                ->on('departments')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });

        Schema::create('employment_details', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->date('hire_date');
            $table->date('termination_date')->nullable();

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employment_details');
        Schema::dropIfExists('users');
        Schema::dropIfExists('departments');
    }
};