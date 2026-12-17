<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'default_home_slug',
        'logo_path',
        'favicon_path',
        'global_head_scripts',
        'global_body_scripts',
        'global_footer_scripts',
        'git_token',
        'git_remote_url',
    ];

    protected function casts(): array
    {
        return [
            'git_token' => 'encrypted',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'default_home_slug' => 'home',
        ]);
    }
}
