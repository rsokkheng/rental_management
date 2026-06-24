<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait HasActiveScope
{
    public static function bootHasActiveScope(): void
    {
        static::addGlobalScope('active', fn($q) => $q->where((new static)->getTable() . '.is_active', 1));
    }

    public function deactivate(): bool
    {
        return $this->update(['is_active' => 0]);
    }

    public function scopeWithInactive(Builder $query): Builder
    {
        return $query->withoutGlobalScope('active');
    }
}
