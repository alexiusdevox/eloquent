<?php

namespace Database\Seeders;

use App\Models\Node;
use App\Models\Reading;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Nodi reali: coordinate datacenter + intensità di carbonio media della rete locale.
        $real = [
            ['name' => 'Frankfurt DC-1', 'provider' => 'Hetzner',  'country_code' => 'DE', 'latitude' => 50.110, 'longitude' => 8.682,  'power_watts' => 3200, 'carbon_intensity' => 380.0],
            ['name' => 'Paris DC-2',      'provider' => 'Scaleway', 'country_code' => 'FR', 'latitude' => 48.857, 'longitude' => 2.352,  'power_watts' => 2100, 'carbon_intensity' => 56.0],
            ['name' => 'Milano DC-1',     'provider' => 'IONOS',    'country_code' => 'IT', 'latitude' => 45.464, 'longitude' => 9.190,  'power_watts' => 1800, 'carbon_intensity' => 320.0],
            ['name' => 'Stockholm DC-1',  'provider' => 'OVH',      'country_code' => 'SE', 'latitude' => 59.329, 'longitude' => 18.069, 'power_watts' => 2500, 'carbon_intensity' => 41.0],
        ];

        foreach ($real as $node) {
            Node::create($node + ['is_active' => true]);
        }

        // Più qualche nodo casuale per popolare la mappa.
        Node::factory(8)->create();

        // Storico letture: 24 campionamenti orari per ogni nodo,
        // oscillando ±25% attorno al consumo nominale.
        foreach (Node::all() as $node) {
            $base = $node->power_watts ?? 1000;
            $rows = [];

            for ($h = 24; $h >= 1; $h--) {
                $rows[] = [
                    'node_id' => $node->id,
                    'recorded_at' => now()->subHours($h),
                    'power_watts' => (int) round($base * (0.75 + mt_rand(0, 50) / 100)),
                ];
            }

            Reading::insert($rows); // bulk insert: una sola query per nodo
        }
    }
}
