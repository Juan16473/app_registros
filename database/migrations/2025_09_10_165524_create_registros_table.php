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
    Schema::create('registros', function (Blueprint $table) {
        $table->id();
        $table->foreignId('animal_id')->constrained('animals')->onDelete('cascade');
        $table->date('fecha');
        $table->decimal('peso', 8, 2);
        $table->string('estado');
        $table->text('observaciones')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
