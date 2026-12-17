<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'url',
        'properties',
    ];

    protected function casts(): array
    {
        return [
            'description' => 'encrypted',
            'ip_address' => 'encrypted',
            'user_agent' => 'encrypted',
            'url' => 'encrypted',
            'properties' => 'encrypted:array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
