<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('site.catalog.table');
        $this->primaryKey = config('site.catalog.key', 'id');
        $this->timestamps = false;
    }

    public function title(): string
    {
        return (string) $this->{config('site.catalog.title')};
    }
}
