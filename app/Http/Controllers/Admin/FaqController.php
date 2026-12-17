<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        if (is_array($request->input('faqs'))) {
            $validated = $request->validate(
                [
                    'faqs'              => ['required', 'array', 'min:1'],
                    'faqs.*.question'   => ['required', 'string', 'max:500'],
                    'faqs.*.answer'     => ['required', 'string', 'max:5000'],
                    'faqs.*.page_scope' => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
                    'faqs.*.order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
                    'faqs.*.is_active'  => ['nullable'],
                ],
                [
                    'faqs.*.question.required' => 'Each FAQ card must have a question.',
                    'faqs.*.answer.required'   => 'Each FAQ card must have an answer.',
                ]
            );

            $createdCount = 0;
            DB::transaction(function () use ($validated, &$createdCount) {
                foreach ($validated['faqs'] as $row) {
                    Faq::create([
                        'question'   => trim($row['question']),
                        'answer'     => trim($row['answer']),
                        'page_scope' => $row['page_scope'],
                        'order'      => (int) ($row['order'] ?? 0),
                        'is_active'  => !empty($row['is_active']),
                    ]);
                    $createdCount++;
                }
            });

            $label = $createdCount === 1 ? 'FAQ' : "{$createdCount} FAQs";
            return redirect()->route('admin.faqs.index')->with('success', "{$label} added successfully.");
        }

        $validated = $request->validate($this->singleFaqRules());
        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        Faq::create($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added successfully.');
    }

    public function bulkEdit(Request $request)
    {
        $selectedScope = $request->input('page_scope', '');
        $query = Faq::query();

        if ($selectedScope !== '' && array_key_exists($selectedScope, Faq::PAGE_SCOPES)) {
            $query->where('page_scope', $selectedScope);
        } else {
            $selectedScope = '';
        }

        $faqs = $query->orderBy('order')->orderBy('id')->get();
        $nextOrder = ((int) Faq::max('order')) + 1;

        return view('admin.faqs.bulk-edit', compact('faqs', 'nextOrder', 'selectedScope'));
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate(
            [
                'filter_scope'            => ['nullable', 'string'],
                'items'                   => ['nullable', 'array'],
                'items.*.id'              => ['required', 'integer', 'exists:faqs,id'],
                'items.*.question'        => ['required_without:items.*._delete', 'nullable', 'string', 'max:500'],
                'items.*.answer'          => ['required_without:items.*._delete', 'nullable', 'string', 'max:5000'],
                'items.*.page_scope'      => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
                'items.*.order'           => ['nullable', 'integer', 'min:0', 'max:9999'],
                'items.*.is_active'       => ['nullable'],
                'items.*._delete'         => ['nullable'],
                'new_faqs'                => ['nullable', 'array'],
                'new_faqs.*.question'     => ['required', 'string', 'max:500'],
                'new_faqs.*.answer'       => ['required', 'string', 'max:5000'],
                'new_faqs.*.page_scope'   => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
                'new_faqs.*.order'        => ['nullable', 'integer', 'min:0', 'max:9999'],
                'new_faqs.*.is_active'    => ['nullable'],
            ],
            [
                'items.*.question.required_without' => 'Question is required unless deleting the row.',
                'items.*.answer.required_without'   => 'Answer is required unless deleting the row.',
                'new_faqs.*.question.required'      => 'Each new FAQ row must have a question.',
                'new_faqs.*.answer.required'        => 'Each new FAQ row must have an answer.',
            ]
        );

        $updated = 0;
        $deleted = 0;
        $added = 0;

        DB::transaction(function () use ($validated, &$updated, &$deleted, &$added) {
            foreach ($validated['items'] ?? [] as $row) {
                $faq = Faq::find($row['id']);
                if (!$faq) {
                    continue;
                }

                if (!empty($row['_delete'])) {
                    $faq->delete();
                    $deleted++;
                    continue;
                }

                $faq->update([
                    'question'   => trim((string) $row['question']),
                    'answer'     => trim((string) $row['answer']),
                    'page_scope' => $row['page_scope'],
                    'order'      => (int) ($row['order'] ?? 0),
                    'is_active'  => !empty($row['is_active']),
                ]);
                $updated++;
            }

            foreach ($validated['new_faqs'] ?? [] as $row) {
                Faq::create([
                    'question'   => trim($row['question']),
                    'answer'     => trim($row['answer']),
                    'page_scope' => $row['page_scope'],
                    'order'      => (int) ($row['order'] ?? 0),
                    'is_active'  => !empty($row['is_active']),
                ]);
                $added++;
            }
        });

        $parts = [];
        if ($updated > 0) $parts[] = "{$updated} updated";
        if ($added > 0) $parts[] = "{$added} added";
        if ($deleted > 0) $parts[] = "{$deleted} deleted";

        $message = $parts
            ? 'FAQs saved (' . implode(', ', $parts) . ').'
            : 'No changes detected.';

        $redirectParams = [];
        if (!empty($validated['filter_scope']) && array_key_exists($validated['filter_scope'], Faq::PAGE_SCOPES)) {
            $redirectParams['page_scope'] = $validated['filter_scope'];
        }

        return redirect()->route('admin.faqs.index', $redirectParams)->with('success', $message);
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate($this->singleFaqRules());

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    private function singleFaqRules(): array
    {
        return [
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string', 'max:5000'],
            'page_scope' => ['required', 'string', Rule::in(array_keys(Faq::PAGE_SCOPES))],
            'order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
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
