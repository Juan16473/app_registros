<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
Schema::create('animales', function (Blueprint $table) {
    $table->id();
    $table->string('codigo')->unique();
    $table->string('raza');
    $table->enum('sexo', ['Macho', 'Hembra']);
    $table->float('peso')->nullable();
    $table->date('fecha_nacimiento')->nullable();
    $table->string('estado')->default('activo');
    $table->timestamps();
});
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
