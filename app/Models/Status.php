<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('site.status.table');
        $this->primaryKey = config('site.status.key', 'id');
        $this->timestamps = false;
    }

    public function title(): string
    {
        return (string) $this->{config('site.status.title')};
    }
}
