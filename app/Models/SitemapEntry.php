<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitemapEntry extends Model
{
    use HasFactory;

    public const CHANGE_FREQUENCIES = [
        'always'  => 'Always',
        'hourly'  => 'Hourly',
        'daily'   => 'Daily',
        'weekly'  => 'Weekly',
        'monthly' => 'Monthly',
        'yearly'  => 'Yearly',
        'never'   => 'Never',
    ];

    public const PRIORITIES = [
        '1.0' => '1.0 (Highest)',
        '0.9' => '0.9 (Very High)',
        '0.8' => '0.8 (High)',
        '0.7' => '0.7 (Above Normal)',
        '0.6' => '0.6 (Normal)',
        '0.5' => '0.5 (Medium)',
        '0.4' => '0.4 (Low)',
        '0.3' => '0.3 (Lower)',
        '0.2' => '0.2 (Very Low)',
        '0.1' => '0.1 (Minimal)',
    ];

    protected $table = 'sitemap_entries';

    protected $fillable = [
        'url',
        'title',
        'type',
        'changefreq',
        'priority',
        'lastmod',
        'is_active',
    ];

    protected $casts = [
        'priority'  => 'float',
        'lastmod'   => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Normalize relative URLs to always begin with '/' while preserving absolute URLs.
     */
    public static function normalizeUrl(string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '' || $trimmed === '/') {
            return '/';
        }

        if (preg_match('/^https?:\/\//i', $trimmed)) {
            return $trimmed;
        }

        return '/' . ltrim($trimmed, '/');
    }

    /**
     * Mutator for URL normalization.
     */
    public function setUrlAttribute(string $value): void
    {
        $this->attributes['url'] = static::normalizeUrl($value);
    }

    /**
     * Resolve full absolute URL for XML output and links.
     */
    public function getFullUrlAttribute(): string
    {
        if (preg_match('/^https?:\/\//i', $this->url)) {
            return $this->url;
        }

        if ($this->url === '/') {
            return rtrim(url('/'), '/') . '/';
        }

        return url($this->url);
    }
}
