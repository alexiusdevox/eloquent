<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['node_id', 'recorded_at', 'power_watts'])]
class Reading extends Model
{
    public $timestamps = false; // ci basta recorded_at, non created_at/updated_at

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'power_watts' => 'integer',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }
}
