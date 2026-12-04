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
        Schema::create('curtains', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('fabric');
            $table->string('dimensions');
            $table->string('color');
            $table->string('img', 500);
            $table->double('price');
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('collection_id');
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('collection_id')->references('id')->on('collections')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curtains');
    }
};
