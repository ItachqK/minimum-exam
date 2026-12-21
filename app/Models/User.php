<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    // Laravel 10: каст задаётся свойством, а не методом casts().
    protected $casts = ['password' => 'hashed'];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('site.user.table');
        $this->primaryKey = config('site.user.key', 'id');
        $this->timestamps = (bool) config('site.user.timestamps', false);
    }

    public function name(): string
    {
        return (string) $this->{config('site.user.name')};
    }

    public function loginName(): string
    {
        return (string) $this->{config('site.user.login')};
    }

    public function isAdmin(): bool
    {
        $role = config('site.user.role');

        return $role !== null
            && (string) $this->{$role} === (string) config('site.user.admin');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, config('site.application.user_fk'));
    }
}
