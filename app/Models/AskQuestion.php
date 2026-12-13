<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AskQuestion extends Model
{
    use HasFactory;

    public const PAGE_SCOPES = [
        'all'       => 'All Pages (Global)',
        'home'      => 'Home Page',
        'education' => 'Education Consultancy',
        'placement' => 'Job Placement',
        'jobs'      => 'Jobs & Job Details',
        'about'     => 'About Us',
        'contact'   => 'Contact Us',
    ];

    protected $table = 'ask_questions';

    protected $fillable = [
        'question',
        'answer',
        'page_scope',
        'keywords',
        'order',
        'is_active',
        'views_count',
    ];

    protected $casts = [
        'order'       => 'integer',
        'is_active'   => 'boolean',
        'views_count' => 'integer',
    ];

    /**
     * Scope active Q&As.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope Q&As relevant to a specific page (includes 'all' global entries).
     */
    public function scopeForPage($query, string $page = 'all')
    {
        return $query->where(function ($q) use ($page) {
            $q->where('page_scope', 'all');
            if ($page !== 'all' && $page !== '') {
                $q->orWhere('page_scope', $page);
            }
        });
    }
}
