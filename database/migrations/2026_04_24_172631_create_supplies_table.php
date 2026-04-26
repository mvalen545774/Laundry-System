<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('supplies', function (Blueprint $table) {
            $table->id();
            $table->string('supply_name');
            $table->decimal('price', 8, 2);
            $table->integer('stock')->default(0);
            $table->string('unit')->default('pc'); // pc, ml, g, sachet, etc.
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('supplies');
    }
};