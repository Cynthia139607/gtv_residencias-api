<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gtv_residencias', function (Blueprint $table) {
            $table->id(); // id autoincremental

            $table->char('no_de_control', 15);
            $table->string('periodo', 50);
            $table->string('proyecto', 255);
            $table->string('opcion', 50);
            $table->integer('num_residentes')->unsigned();

            $table->string('nombre_empresa', 150);
            $table->string('giro', 100);
            $table->string('rfc', 15);
            $table->string('domicilio_dependencia', 255);
            $table->string('colonia_dependencia', 100);
            $table->string('cp_dependencia', 10);
            $table->string('fax_dependencia', 15)->nullable();
            $table->string('tel_dependencia', 15);

            $table->text('mision')->nullable();
            $table->string('titular', 150);
            $table->string('puesto_titular', 100);

            // No timestamps
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gtv_residencias');
    }
};
