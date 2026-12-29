<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('generic');
            $table->string('manufacturer')->default('');
            $table->string('pack')->default('');
            $table->decimal('mrp', 10, 2)->default(0);
            $table->decimal('ptr', 10, 2)->default(0);
            $table->decimal('ptc', 10, 2)->default(0);
            $table->boolean('available')->default(true);
            $table->string('category')->default('General');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
