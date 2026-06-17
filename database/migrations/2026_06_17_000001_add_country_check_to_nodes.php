<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Lista inline: i 27 codici UE. Tenuta uguale a Node::EU_COUNTRIES.
    private string $euList = "'AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE'";

    public function up(): void
    {
        // Data residency garantita a livello di DB: nemmeno una query SQL
        // grezza può inserire un nodo fuori dall'UE. Difesa in profondità,
        // oltre alla validazione applicativa (NodeRequest).
        DB::statement("ALTER TABLE nodes ADD CONSTRAINT nodes_country_eu CHECK (country_code IN ({$this->euList}))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE nodes DROP CONSTRAINT IF EXISTS nodes_country_eu');
    }
};
