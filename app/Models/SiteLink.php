<?php

namespace App\Models;

use Database\Factories\SiteLinkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteLink extends Model
{
    /** @use HasFactory<SiteLinkFactory> */
    use HasFactory;

    protected $fillable = [
        'label',
        'url',
        'group',
        'icon',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
