<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company',
        'tax_number',
        'first_name',
        'last_name',
        'phone',
        'email',
        'note',
    ];

    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class);
    }

    public function isCompany(): bool
    {
        return ! empty($this->company);
    }

    // ime za prikaz: podjetje ali ime in priimek osebe
    public function fullName(): string
    {
        return $this->isCompany() ? $this->company : $this->contactName();
    }

    public function contactName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
