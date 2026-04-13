<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('name'); // vārds uzvārds
            $table->string('class_department'); // klase vai nodaļa

            $table->enum('category', ['hardware', 'software', 'network']);
            $table->enum('priority', ['low', 'medium', 'high']);

            $table->string('title');
            $table->text('description');

            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');

            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};