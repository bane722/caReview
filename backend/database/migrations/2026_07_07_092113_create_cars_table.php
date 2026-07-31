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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('make');
            $table->string('model');
            $table->integer('year');
            $table->text('overview');
            $table->decimal('comfort',2,1);
            $table->decimal('interior_design',2,1);
            $table->decimal('performance',2,1);
            $table->decimal('value_for_money',2,1);
            $table->decimal('exterior_styling',2,1);
            $table->decimal('reliability',2,1);
            $table->decimal('global',3,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
