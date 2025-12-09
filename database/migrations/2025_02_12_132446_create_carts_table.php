<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'saved_for_later', 'abandoned', 'converted_to_order'])
                  ->default('active');
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();

            // Index pour optimiser les recherches
            $table->index(['client_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};
