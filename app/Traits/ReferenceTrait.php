<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Event;

trait ReferenceTrait
{
    protected static function bootReferenceTrait(): void
    {
        // parent::boot();

        Event::listen('eloquent.creating: ' . static::class, function ($model) {
            $model->uuid = Str::uuid();
            $model->reference = Str::random(8);
        });
    }
}