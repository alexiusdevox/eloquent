<?php

namespace Database\Factories;

use App\Models\Node;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Node>
 */
class NodeFactory extends Factory
{
    protected $model = Node::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->city().' DC-'.$this->faker->numberBetween(1, 9),
            'provider' => $this->faker->randomElement(['Hetzner', 'OVH', 'Scaleway', 'IONOS']),
            'country_code' => $this->faker->randomElement(Node::EU_COUNTRIES),
            'latitude' => $this->faker->latitude(36, 60),   // grosso modo l'Europa
            'longitude' => $this->faker->longitude(-10, 30),
            'power_watts' => $this->faker->numberBetween(200, 4000),
            'carbon_intensity' => $this->faker->randomFloat(2, 50, 650),
            'is_active' => $this->faker->boolean(85),
        ];
    }
}
