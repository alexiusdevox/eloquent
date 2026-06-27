<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Lista inline: i 27 codici UE. Tenuta uguale a Node::EU_COUNTRIES.
    private string $euList = "'AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE'";

    public function up(): void
    {
        // Data residency a livello di DB: nemmeno una query grezza può inserire
        // un nodo fuori UE. Difesa in profondità oltre alla validazione (NodeRequest).
        // ponytail: SQLite non supporta ADD CONSTRAINT via ALTER → lì il presidio
        // è solo la validazione applicativa. Su Postgres (produzione) il vincolo c'è.
        // upgrade: se SQLite diventa target di produzione, replica il CHECK via trigger SQLite.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE nodes ADD CONSTRAINT nodes_country_eu CHECK (country_code IN ({$this->euList}))");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE nodes DROP CONSTRAINT IF EXISTS nodes_country_eu');
        }
    }
};
