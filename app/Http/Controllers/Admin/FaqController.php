<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('page_scope')) {
            $query->where('page_scope', $request->input('page_scope'));
        }

        $faqs = $query->orderBy('order')->orderBy('id')->paginate(15)->withQueryString();

        $stats = [
            'total'    => Faq::count(),
            'active'   => Faq::where('is_active', true)->count(),
            'inactive' => Faq::where('is_active', false)->count(),
        ];

        $sectionSettings = [
            'faq_section_badge'    => SiteSetting::get('faq_section_badge', 'FAQs'),
            'faq_section_title'    => SiteSetting::get('faq_section_title', 'Frequently Asked Questions'),
            'faq_section_subtitle' => SiteSetting::get('faq_section_subtitle', 'Clear answers to common questions about our finance, education, and placement services.'),
        ];

        return view('admin.faqs.index', compact('faqs', 'stats', 'sectionSettings'));
    }

    public function create()
    {
        $nextOrder = ((int) Faq::max('order')) + 1;
        return view('admin.faqs.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string', 'max:5000'],
            'page_scope' => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
            'order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        Faq::create($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added successfully.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string', 'max:5000'],
            'page_scope' => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
            'order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    public function toggle(Faq $faq)
    {
        $faq->update(['is_active' => !$faq->is_active]);

        $state = $faq->is_active ? 'activated' : 'hidden';
        return redirect()->route('admin.faqs.index')->with('success', "FAQ {$state} successfully.");
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'faq_section_badge'    => ['nullable', 'string', 'max:80'],
            'faq_section_title'    => ['required', 'string', 'max:255'],
            'faq_section_subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        SiteSetting::set('faq_section_badge', $validated['faq_section_badge'] ?? 'FAQs', 'text', 'faqs');
        SiteSetting::set('faq_section_title', $validated['faq_section_title'], 'text', 'faqs');
        SiteSetting::set('faq_section_subtitle', $validated['faq_section_subtitle'] ?? '', 'textarea', 'faqs');

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ section heading updated successfully.');
    }
}
