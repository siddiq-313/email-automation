<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class SenderEmail extends Model
{
    protected $fillable = [
        'name',
        'email',
        'app_password',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function appPassword(): Attribute
    {
        return Attribute::make(
            get: fn($value) => decrypt($value),
            set: fn($value) => encrypt($value),
        );
    }

    public function recipients()
    {
        return $this->hasMany(Recipient::class);
    }

    public function logs()
    {
        return $this->hasMany(EmailLog::class);
    }
}
