<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Computer extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'in_progress' => 'V delu',
        'completed' => 'Čaka na prevzem',
        'picked_up' => 'Prevzet',
    ];

    protected $fillable = [
        'customer_id',
        'brand',
        'model',
        'serial_number',
        'accessories',
        'problem',
        'work_done',
        'estimated_price',
        'received_at',
        'completed_at',
        'picked_up_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_price' => 'decimal:2',
            'received_at' => 'datetime',
            'completed_at' => 'datetime',
            'picked_up_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function extraRepairs(): HasMany
    {
        return $this->hasMany(ExtraRepair::class);
    }

    // predvidena cena + vsa dodatna popravila
    public function totalPrice(): float
    {
        return (float) $this->estimated_price + (float) $this->extraRepairs->sum('price');
    }

    public function status(): string
    {
        if ($this->picked_up_at) {
            return 'picked_up';
        }

        return $this->completed_at ? 'completed' : 'in_progress';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status()];
    }

    public function number(): string
    {
        return '#' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function daysInShop(): int
    {
        $end = $this->completed_at ?? now();

        return (int) $this->received_at->diffInDays($end);
    }

    // pravilna slovenska oblika: 1 dan, 2 dneva, 3 dnevi, 5 dni
    public function daysLabel(): string
    {
        $days = $this->daysInShop();

        if ($days === 0) {
            return 'manj kot 1 dan';
        }

        return $days . ' ' . match ($days) {
            1 => 'dan',
            2 => 'dneva',
            3, 4 => 'dnevi',
            default => 'dni',
        };
    }

    public function name(): string
    {
        return trim($this->brand . ' ' . $this->model);
    }
}
