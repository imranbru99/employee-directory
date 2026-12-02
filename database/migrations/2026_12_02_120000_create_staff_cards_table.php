<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('desk');
            $table->date('joined_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_cards');
    }
};
