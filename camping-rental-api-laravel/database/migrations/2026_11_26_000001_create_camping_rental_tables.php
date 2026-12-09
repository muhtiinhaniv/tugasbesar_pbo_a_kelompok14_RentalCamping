<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone');
            $t->string('email');
            $t->timestamps();
        });

        Schema::create('equipment', function (Blueprint $t) {
            $t->id();
            $t->string('category');
            $t->string('name');
            $t->decimal('daily_price', 12, 2);
            $t->unsignedInteger('stock');
            $t->json('specs')->nullable();
            $t->timestamps();
        });

        Schema::create('rentals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained('customers');
            $t->date('start_date');
            $t->date('end_date');
            $t->string('pricing');
            $t->string('status');
            $t->decimal('damage_fee', 12, 2)->default(0);
            $t->decimal('late_fee', 12, 2)->default(0);
            $t->date('returned_at')->nullable();
            $t->timestamps();
        });

        Schema::create('rental_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $t->foreignId('equipment_id')->constrained('equipment');
            $t->string('equipment_name');
            $t->unsignedInteger('quantity');
            $t->decimal('daily_price', 12, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_items');
        Schema::dropIfExists('rentals');
        Schema::dropIfExists('equipment');
        Schema::dropIfExists('customers');
    }
};
