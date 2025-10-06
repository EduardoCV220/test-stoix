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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // equivalente a bigint unsigned auto_increment
            $table->string('title'); // varchar(255) NOT NULL
            $table->text('description')->nullable(); // text, pode ser nulo
            $table->boolean('is_completed')->default(false); // tinyint(1) com default 0
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
