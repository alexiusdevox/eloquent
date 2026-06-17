<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Letture nel tempo: una riga per ogni campionamento di consumo di un nodo.
        // Da qui costruiamo i grafici di efficienza energetica e CO2.
        Schema::create('readings', function (Blueprint $table) {
            $table->id();

            // FK con cancellazione a cascata: se elimino un nodo, spariscono le sue letture.
            $table->foreignId('node_id')->constrained()->cascadeOnDelete();

            $table->timestamp('recorded_at');
            $table->unsignedInteger('power_watts'); // consumo istantaneo in Watt

            // Indice composto: le query saranno sempre "letture di QUEL nodo, ordinate nel tempo".
            $table->index(['node_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
