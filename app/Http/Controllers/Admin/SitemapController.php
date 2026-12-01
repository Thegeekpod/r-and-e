<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitemapEntry;
use App\Models\SiteSetting;
use App\Services\SitemapService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SitemapController extends Controller
{
    public function __construct(private SitemapService $sitemapService)
    {
    }

    /**
     * Display the sitemap manager dashboard & URL entries.
     */
    public function index(Request $request)
    {
        if (SitemapEntry::count() === 0) {
            $this->sitemapService->sync();
        }

        $query = SitemapEntry::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('url', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $entries = $query->orderByDesc('priority')->orderBy('url')->paginate(20)->withQueryString();

        $stats = [
            'total'    => SitemapEntry::count(),
            'active'   => SitemapEntry::where('is_active', true)->count(),
            'inactive' => SitemapEntry::where('is_active', false)->count(),
        ];

        $sitemapMode = SiteSetting::get('sitemap_mode', 'auto');
        $generatedXml = $this->sitemapService->buildXml();
        $customXml = SiteSetting::get('sitemap_custom_xml', $generatedXml);

        return view('admin.sitemap.index', compact(
            'entries',
            'stats',
            'sitemapMode',
            'generatedXml',
            'customXml'
        ));
    }

    /**
     * Show the form for creating a new sitemap URL entry.
     */
    public function create()
    {
        return view('admin.sitemap.create');
    }

    /**
     * Store a newly created sitemap URL entry.
     */
    public function store(Request $request)
    {
        $normalizedUrl = SitemapEntry::normalizeUrl((string) $request->input('url', ''));
        $request->merge(['url' => $normalizedUrl]);

        $validated = $request->validate([
            'url'        => ['required', 'string', 'max:255', 'unique:sitemap_entries,url'],
            'title'      => ['nullable', 'string', 'max:255'],
            'type'       => ['required', 'string', Rule::in(['page', 'blog', 'blog_category', 'job', 'custom'])],
            'changefreq' => ['required', 'string', Rule::in(array_keys(SitemapEntry::CHANGE_FREQUENCIES))],
            'priority'   => ['required', 'numeric', 'min:0', 'max:1'],
            'lastmod'    => ['nullable', 'date'],
        ], [
            'url.required' => 'The URL field is required.',
            'url.unique'   => 'This URL already exists in the sitemap.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['lastmod'] = !empty($validated['lastmod']) ? $validated['lastmod'] : now();

        SitemapEntry::create($validated);

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap URL entry added successfully.');
    }

    /**
     * Show the form for editing an existing sitemap URL entry.
     */
    public function edit(SitemapEntry $sitemap)
    {
        return view('admin.sitemap.edit', compact('sitemap'));
    }

    /**
     * Update an existing sitemap URL entry.
     */
    public function update(Request $request, SitemapEntry $sitemap)
    {
        $normalizedUrl = SitemapEntry::normalizeUrl((string) $request->input('url', ''));
        $request->merge(['url' => $normalizedUrl]);

        $validated = $request->validate([
            'url'        => ['required', 'string', 'max:255', Rule::unique('sitemap_entries', 'url')->ignore($sitemap->id)],
            'title'      => ['nullable', 'string', 'max:255'],
            'type'       => ['required', 'string', Rule::in(['page', 'blog', 'blog_category', 'job', 'custom'])],
            'changefreq' => ['required', 'string', Rule::in(array_keys(SitemapEntry::CHANGE_FREQUENCIES))],
            'priority'   => ['required', 'numeric', 'min:0', 'max:1'],
            'lastmod'    => ['nullable', 'date'],
        ], [
            'url.required' => 'The URL field is required.',
            'url.unique'   => 'This URL already exists in the sitemap.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['lastmod'] = !empty($validated['lastmod']) ? $validated['lastmod'] : now();

        $sitemap->update($validated);

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap entry updated successfully.');
    }

    /**
     * Quick toggle whether a URL entry is included in sitemap.xml.
     */
    public function toggle(SitemapEntry $sitemap)
    {
        $sitemap->update(['is_active' => !$sitemap->is_active]);

        $state = $sitemap->is_active ? 'enabled in' : 'excluded from';
        return redirect()->route('admin.sitemap.index')->with('success', "URL '{$sitemap->url}' {$state} sitemap.xml.");
    }

    /**
     * Delete a sitemap URL entry.
     */
    public function destroy(SitemapEntry $sitemap)
    {
        $sitemap->delete();

        return redirect()->route('admin.sitemap.index')->with('success', 'Sitemap entry deleted successfully.');
    }

    /**
     * Sync missing public pages, blog posts, blog categories, and jobs into sitemap.
     */
    public function sync()
    {
        $added = $this->sitemapService->sync();

        $msg = $added > 0
            ? "Synced site URLs successfully! Added {$added} new URL(s)."
            : 'Site URLs are already up to date. No new URLs found.';

        return redirect()->route('admin.sitemap.index')->with('success', $msg);
    }

    /**
     * Save XML generation mode (auto vs custom raw XML) and custom XML content.
     */
    public function updateXml(Request $request)
    {
        $validated = $request->validate([
            'sitemap_mode'       => ['required', 'string', Rule::in(['auto', 'custom'])],
            'sitemap_custom_xml' => ['nullable', 'string'],
        ]);

        $mode = $validated['sitemap_mode'];
        $customXml = trim((string) ($validated['sitemap_custom_xml'] ?? ''));

        if ($mode === 'custom') {
            if ($customXml === '') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Custom XML content cannot be empty when Custom XML mode is selected.');
            }

            libxml_use_internal_errors(true);
            $parsed = simplexml_load_string($customXml);
            $xmlErrors = libxml_get_errors();
            libxml_clear_errors();

            if ($parsed === false || !empty($xmlErrors)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Invalid XML syntax. Please verify your sitemap XML tags before saving.');
            }
        }

        SiteSetting::set('sitemap_mode', $mode, 'text', 'seo');
        if ($customXml !== '') {
            SiteSetting::set('sitemap_custom_xml', $customXml, 'textarea', 'seo');
        }

        return redirect()->route('admin.sitemap.index', ['tab' => 'xml'])
            ->with('success', $mode === 'custom'
                ? 'Custom sitemap.xml saved and activated!'
                : 'Switched to Dynamic Sitemap Mode (generated from URL entries).');
    }
}
