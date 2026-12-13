<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AskQuestion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AskQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = AskQuestion::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        if ($request->filled('page_scope')) {
            $query->where('page_scope', $request->input('page_scope'));
        }

        $questions = $query->orderBy('order')->orderByDesc('id')->paginate(15)->withQueryString();

        $stats = [
            'total'    => AskQuestion::count(),
            'active'   => AskQuestion::where('is_active', true)->count(),
            'inactive' => AskQuestion::where('is_active', false)->count(),
            'views'    => (int) AskQuestion::sum('views_count'),
        ];

        return view('admin.ask_questions.index', compact('questions', 'stats'));
    }

    public function create()
    {
        $nextOrder = ((int) AskQuestion::max('order')) + 1;
        return view('admin.ask_questions.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string', 'max:5000'],
            'page_scope' => ['required', 'string', Rule::in(array_keys(AskQuestion::PAGE_SCOPES))],
            'keywords'   => ['nullable', 'string', 'max:500'],
            'order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        AskQuestion::create($validated);

        return redirect()->route('admin.ask-questions.index')->with('success', 'Question & Answer added successfully.');
    }

    public function edit(AskQuestion $askQuestion)
    {
        return view('admin.ask_questions.edit', compact('askQuestion'));
    }

    public function update(Request $request, AskQuestion $askQuestion)
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'max:500'],
            'answer'     => ['required', 'string', 'max:5000'],
            'page_scope' => ['required', 'string', Rule::in(array_keys(AskQuestion::PAGE_SCOPES))],
            'keywords'   => ['nullable', 'string', 'max:500'],
            'order'      => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['order'] = (int) ($validated['order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        $askQuestion->update($validated);

        return redirect()->route('admin.ask-questions.index')->with('success', 'Question & Answer updated successfully.');
    }

    public function toggle(AskQuestion $askQuestion)
    {
        $askQuestion->update(['is_active' => !$askQuestion->is_active]);

        $state = $askQuestion->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.ask-questions.index')->with('success', "Question {$state} successfully.");
    }

    public function destroy(AskQuestion $askQuestion)
    {
        $askQuestion->delete();

        return redirect()->route('admin.ask-questions.index')->with('success', 'Question & Answer deleted successfully.');
    }

    /**
     * Download sample CSV template for bulk Q&A upload.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ask-questions-sample.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['question', 'answer', 'page_scope', 'keywords', 'order', 'is_active']);
            fputcsv($out, [
                'How long does GST registration take?',
                'GST registration typically takes 3 to 7 working days once all required KYC and business documents are verified.',
                'all',
                'gst, registration, tax, time',
                '10',
                '1',
            ]);
            fputcsv($out, [
                'Do you assist with outstation college admissions?',
                'Yes, we provide complete counseling and admission support for top partner colleges and universities across India.',
                'education',
                'college, admission, outstation, counseling',
                '11',
                '1',
            ]);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk upload / import Q&A entries from a CSV file.
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return redirect()->back()->with('error', 'Could not read uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return redirect()->back()->with('error', 'The uploaded CSV file is empty.');
        }

        // Strip UTF-8 BOM if present and normalize headers
        $header = array_map(function ($col) {
            return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $col)));
        }, $header);

        $qIdx = array_search('question', $header, true);
        $aIdx = array_search('answer', $header, true);

        if ($qIdx === false || $aIdx === false) {
            fclose($handle);
            return redirect()->back()->with('error', 'CSV must include "question" and "answer" columns.');
        }

        $scopeIdx = array_search('page_scope', $header, true);
        $kwIdx = array_search('keywords', $header, true);
        $orderIdx = array_search('order', $header, true);
        $activeIdx = array_search('is_active', $header, true);

        $validScopes = array_keys(AskQuestion::PAGE_SCOPES);
        $imported = 0;
        $updated = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $question = trim((string) ($row[$qIdx] ?? ''));
            $answer = trim((string) ($row[$aIdx] ?? ''));

            if ($question === '' || $answer === '') {
                continue;
            }

            $scope = $scopeIdx !== false ? strtolower(trim((string) ($row[$scopeIdx] ?? 'all'))) : 'all';
            if (!in_array($scope, $validScopes, true)) {
                $scope = 'all';
            }

            $keywords = $kwIdx !== false ? trim((string) ($row[$kwIdx] ?? '')) : null;
            $order = $orderIdx !== false ? (int) ($row[$orderIdx] ?? 0) : 0;
            $activeRaw = $activeIdx !== false ? strtolower(trim((string) ($row[$activeIdx] ?? '1'))) : '1';
            $isActive = !in_array($activeRaw, ['0', 'false', 'no', 'inactive'], true);

            $existing = AskQuestion::where('question', $question)->first();
            if ($existing) {
                $existing->update([
                    'answer'     => $answer,
                    'page_scope' => $scope,
                    'keywords'   => $keywords ?: $existing->keywords,
                    'order'      => $order,
                    'is_active'  => $isActive,
                ]);
                $updated++;
            } else {
                AskQuestion::create([
                    'question'   => $question,
                    'answer'     => $answer,
                    'page_scope' => $scope,
                    'keywords'   => $keywords,
                    'order'      => $order,
                    'is_active'  => $isActive,
                ]);
                $imported++;
            }
        }

        fclose($handle);

        return redirect()->route('admin.ask-questions.index')
            ->with('success', "CSV import complete! Added {$imported} new Q&A(s) and updated {$updated} existing Q&A(s).");
    }
}
