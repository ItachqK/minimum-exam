<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('site.application.table');
        $this->primaryKey = config('site.application.key', 'id');
        $this->timestamps = (bool) config('site.application.timestamps', false);
    }

    public function getCasts(): array
    {
        $date = config('site.application.date');

        return $date ? [$date => 'date'] : [];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, config('site.application.user_fk'));
    }

    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class, config('site.application.catalog_fk'));
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, config('site.application.status_fk'));
    }

    public function catalogTitle(): string
    {
        return $this->catalog ? $this->catalog->title() : '—';
    }

    public function dateValue(): ?string
    {
        $column = config('site.application.date');
        $value = $column ? $this->{$column} : null;

        return $value ? \Illuminate\Support\Carbon::parse($value)->format('d.m.Y') : null;
    }

    public function paymentValue(): ?string
    {
        $column = config('site.application.payment');

        return $column ? (string) $this->{$column} : null;
    }

    public function statusTitle(): string
    {
        return $this->status ? $this->status->title() : '—';
    }

    public function review(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Review::class, config('site.review.application_fk'));
    }

    public function hasReview(): bool
    {
        return config('site.review') !== null && $this->review()->exists();
    }

    /** Отзыв — только после смены статуса и только один раз. */
    public function canReview(): bool
    {
        if (config('site.review') === null) {
            return false;
        }

        $first = Status::orderBy(config('site.status.key', 'id'))->first();

        if ($first === null) {
            return false;
        }

        $statusColumn = config('site.application.status_fk');

        return (string) $this->{$statusColumn} !== (string) $first->getKey()
            && ! $this->hasReview();
    }

    /** Следующий статус по порядку id — переход только вперёд. */
    public function nextStatus(): ?Status
    {
        $key = config('site.status.key', 'id');
        $ids = Status::orderBy($key)->pluck($key)->all();
        $current = $this->{config('site.application.status_fk')};
        $index = array_search($current, $ids, true);

        return $index === false || ! isset($ids[$index + 1])
            ? null
            : Status::find($ids[$index + 1]);
    }
}
