<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;

  return new class extends Migration
  {
      public function up(): void
      {
          Schema::create('nodes', function (Blueprint $table) {
              $table->id();

              $table->string('name');                          // es. "Frankfurt DC-1"
              $table->string('provider')->nullable();          // es. "Hetzner", "OVH"

              // Data residency: il codice paese ISO è il campo di conformità più importante.
              $table->char('country_code', 2);                 // "DE", "FR", "IT"...

              // Posizione geografica per la mappa dei nodi.
              $table->decimal('latitude', 9, 6)->nullable();
              $table->decimal('longitude', 9, 6)->nullable();

              // Dati energetici grezzi: la CO2 la calcoleremo da questi.
              $table->unsignedInteger('power_watts')->nullable();      // consumo medio in Watt
              $table->decimal('carbon_intensity', 8, 2)->nullable();   // gCO2/kWh della rete elettricalocale

              $table->boolean('is_active')->default(true);

              $table->timestamps();                            // created_at + updated_at
          });
      }

      public function down(): void
      {
          Schema::dropIfExists('nodes');
      }
  };