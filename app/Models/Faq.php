<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    public const PAGE_SCOPES = [
        'all'       => 'All Pages (Global)',
        'home'      => 'Home Page',
        'finance'   => 'Finance & Taxation',
        'education' => 'Education Consultancy',
        'placement' => 'Job Placement',
        'jobs'      => 'Jobs & Job Details',
        'about'     => 'About Us',
        'contact'   => 'Contact Us',
        'legal'     => 'Privacy & Copyright',
    ];

    protected $table = 'faqs';

    protected $fillable = [
        'question',
        'answer',
        'page_scope',
        'order',
        'is_active',
    ];

    protected $casts = [
        'order'     => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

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
