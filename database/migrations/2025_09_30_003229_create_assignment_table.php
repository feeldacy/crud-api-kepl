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
        Schema::create('assignment', function (Blueprint $table) {
            $table->id();
            $table->string('assignment_name')->nullable(false)->unique();
            $table->string('description')->nullable(true);
            $table->date('due_date')->nullable(false);
            $table->unsignedBigInteger('status_id')->nullable(true);
            $table->timestamps();

            $table->foreign('status_id')->references('id')->on('status')->onDelete('set null')->onUpdate('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment');
    }
};
