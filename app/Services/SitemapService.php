<?php

namespace App\Services;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\JobPosting;
use App\Models\SitemapEntry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;

class SitemapService
{
    /**
     * Discover site routes, blog categories, published blog posts, and published jobs,
     * adding any missing URLs without overwriting customized entries.
     */
    public function sync(): int
    {
        if (!Schema::hasTable('sitemap_entries')) {
            return 0;
        }

        $createdCount = 0;

        $staticPages = [
            [
                'url'        => '/',
                'title'      => 'Home Page',
                'type'       => 'page',
                'changefreq' => 'daily',
                'priority'   => 1.0,
                'is_active'  => SiteSetting::get('page_home_status', '1') === '1',
            ],
            [
                'url'        => '/finance',
                'title'      => 'Finance & Taxation',
                'type'       => 'page',
                'changefreq' => 'weekly',
                'priority'   => 0.9,
                'is_active'  => SiteSetting::get('page_finance_status', '1') === '1',
            ],
            [
                'url'        => '/education',
                'title'      => 'Education Consultancy',
                'type'       => 'page',
                'changefreq' => 'weekly',
                'priority'   => 0.9,
                'is_active'  => SiteSetting::get('page_education_status', '1') === '1',
            ],
            [
                'url'        => '/placement',
                'title'      => 'Job Placement Services',
                'type'       => 'page',
                'changefreq' => 'weekly',
                'priority'   => 0.9,
                'is_active'  => SiteSetting::get('page_placement_status', '0') === '1',
            ],
            [
                'url'        => '/jobs',
                'title'      => 'All Job Openings',
                'type'       => 'page',
                'changefreq' => 'daily',
                'priority'   => 0.8,
                'is_active'  => true,
            ],
            [
                'url'        => '/about',
                'title'      => 'About Us',
                'type'       => 'page',
                'changefreq' => 'monthly',
                'priority'   => 0.8,
                'is_active'  => SiteSetting::get('page_about_status', '1') === '1',
            ],
            [
                'url'        => '/blog',
                'title'      => 'Blog & Insights',
                'type'       => 'page',
                'changefreq' => 'daily',
                'priority'   => 0.8,
                'is_active'  => true,
            ],
            [
                'url'        => '/contact',
                'title'      => 'Contact Us',
                'type'       => 'page',
                'changefreq' => 'monthly',
                'priority'   => 0.7,
                'is_active'  => SiteSetting::get('page_contact_status', '1') === '1',
            ],
            [
                'url'        => '/privacy-policy',
                'title'      => 'Privacy Policy',
                'type'       => 'page',
                'changefreq' => 'yearly',
                'priority'   => 0.4,
                'is_active'  => true,
            ],
            [
                'url'        => '/copyright',
                'title'      => 'Copyright',
                'type'       => 'page',
                'changefreq' => 'yearly',
                'priority'   => 0.4,
                'is_active'  => true,
            ],
        ];

        foreach ($staticPages as $page) {
            $entry = SitemapEntry::firstOrCreate(
                ['url' => $page['url']],
                [
                    'title'      => $page['title'],
                    'type'       => $page['type'],
                    'changefreq' => $page['changefreq'],
                    'priority'   => $page['priority'],
                    'lastmod'    => now(),
                    'is_active'  => $page['is_active'],
                ]
            );
            if ($entry->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        if (Schema::hasTable('blog_categories')) {
            $categories = BlogCategory::where('status', 'active')->orderBy('order')->get();
            foreach ($categories as $category) {
                $url = '/blog/category/' . $category->slug;
                $entry = SitemapEntry::firstOrCreate(
                    ['url' => $url],
                    [
                        'title'      => 'Blog Category: ' . $category->name,
                        'type'       => 'blog_category',
                        'changefreq' => 'weekly',
                        'priority'   => 0.7,
                        'lastmod'    => $category->updated_at ?? now(),
                        'is_active'  => true,
                    ]
                );
                if ($entry->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        if (Schema::hasTable('blog_posts')) {
            $posts = BlogPost::where('status', 'published')->latest('published_at')->get();
            foreach ($posts as $post) {
                $url = '/blog/' . $post->slug;
                $entry = SitemapEntry::firstOrCreate(
                    ['url' => $url],
                    [
                        'title'      => 'Blog: ' . $post->title,
                        'type'       => 'blog',
                        'changefreq' => 'weekly',
                        'priority'   => 0.8,
                        'lastmod'    => $post->updated_at ?? $post->published_at ?? now(),
                        'is_active'  => true,
                    ]
                );
                if ($entry->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        if (Schema::hasTable('job_postings')) {
            $jobs = JobPosting::where('status', 'published')->latest()->get();
            foreach ($jobs as $job) {
                $url = '/jobs/' . $job->slug;
                $entry = SitemapEntry::firstOrCreate(
                    ['url' => $url],
                    [
                        'title'      => 'Job: ' . $job->title,
                        'type'       => 'job',
                        'changefreq' => 'daily',
                        'priority'   => 0.8,
                        'lastmod'    => $job->updated_at ?? now(),
                        'is_active'  => true,
                    ]
                );
                if ($entry->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        return $createdCount;
    }

    /**
     * Build standard XML sitemap string from active SitemapEntry records.
     */
    public function buildXml(): string
    {
        if (Schema::hasTable('sitemap_entries') && SitemapEntry::count() === 0) {
            $this->sync();
        }

        $entries = Schema::hasTable('sitemap_entries')
            ? SitemapEntry::where('is_active', true)
                ->orderByDesc('priority')
                ->orderBy('url')
                ->get()
            : collect();

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($entries as $entry) {
            $loc = htmlspecialchars($entry->full_url, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = ($entry->lastmod ?? $entry->updated_at ?? now())->toAtomString();
            $changefreq = htmlspecialchars($entry->changefreq ?: 'weekly', ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $priority = number_format((float) $entry->priority, 1, '.', '');

            $lines[] = '    <url>';
            $lines[] = "        <loc>{$loc}</loc>";
            $lines[] = "        <lastmod>{$lastmod}</lastmod>";
            $lines[] = "        <changefreq>{$changefreq}</changefreq>";
            $lines[] = "        <priority>{$priority}</priority>";
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines) . "\n";
    }

    /**
     * Get the active sitemap XML output (respecting custom XML mode if enabled).
     */
    public function getXmlOutput(): string
    {
        $mode = SiteSetting::get('sitemap_mode', 'auto');
        if ($mode === 'custom') {
            $customXml = trim((string) SiteSetting::get('sitemap_custom_xml', ''));
            if ($customXml !== '') {
                return $customXml;
            }
        }

        return $this->buildXml();
    }
}
