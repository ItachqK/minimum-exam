<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $config = (array) config('site.review');

        $this->table = $config['table'] ?? 'reviews';
        $this->timestamps = false;
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class, config('site.review.application_fk'));
    }

    public function textValue(): string
    {
        return (string) $this->{config('site.review.text')};
    }
}
