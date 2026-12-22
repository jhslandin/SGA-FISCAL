<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function comprobarBaseLocal(): void
    {
        $local = realpath(database_path('sga_local.sqlite'));
        if (! app()->environment('local') || $local === false
            || DB::connection()->getDriverName() !== 'sqlite'
            || realpath(DB::connection()->getDatabaseName()) !== $local) {
            throw new \RuntimeException('Migración exclusiva de sga_local.sqlite. No ejecutar sobre la base del grupo.');
        }
    }

    public function up(): void
    {
        $this->comprobarBaseLocal();

        Schema::create('cu20_horario_clases', function (Blueprint $table) {
            $table->id();
            $table->string('horario_lectivo', 100);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('lunes', 100);
            $table->string('martes', 100);
            $table->string('miercoles', 100);
            $table->string('jueves', 100);
            $table->string('viernes', 100);
            $table->index('horario_lectivo', 'idx_horario_lectivo');
            $table->index('hora_inicio', 'idx_horario_hora_inicio');
        });

        Schema::create('eventos_institucionales', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->string('nombre', 100);
            $table->string('descripcion', 255);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->string('lugar', 100);
            $table->string('estado', 30);
            $table->index(['codigo', 'fecha_inicio'], 'idx_eventos_institucionales');
        });

        Schema::create('actividades_evento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->nullable()
                ->constrained('eventos_institucionales')->nullOnDelete();
            $table->string('nombre', 100);
            $table->string('descripcion', 255);
            $table->string('responsable', 100);
            $table->date('fecha_limite');
            $table->string('estado', 30);
            $table->index(['evento_id', 'fecha_limite'], 'idx_actividades_evento');
        });
    }

    public function down(): void
    {
        $this->comprobarBaseLocal();
        Schema::dropIfExists('actividades_evento');
        Schema::dropIfExists('eventos_institucionales');
        Schema::dropIfExists('cu20_horario_clases');
    }
};
