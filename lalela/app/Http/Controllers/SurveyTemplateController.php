<?php
namespace App\Http\Controllers;

use App\Models\SurveyTemplates;
use App\Models\Question;
use Illuminate\Http\Request;

class SurveyTemplateController extends Controller
{
public function index(Request $request)
{
    $user = auth()->user();

    $query = SurveyTemplates::with(['questions', 'enterprise']);

    // 🔐 ENTERPRISE SCOPING
    if ($user->group_id != 1) {
        $query->where('enterprise_id', $user->enterprise_id);
    }

    // 🔎 SEARCH
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // 📅 DATE FILTER (both admin & enterprise)
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }


    // 🏢 ADMIN ONLY: ENTERPRISE FILTER
    if ($user->group_id == 1 && $request->filled('enterprise_id')) {
        $query->where('enterprise_id', $request->enterprise_id);
    }

    $templates = $query->latest()->paginate(10);

    return view('templates.index', compact('templates'));
}

   public function store(Request $request)
{
    $user = auth()->user();

    $data = $request->validate([
    'name' => 'required|string',
    'description' => 'nullable|string',
    'intro_message' => 'nullable|string',
    'questions' => 'required|array',

    'questions.*.text' => 'required|string',
    'questions.*.type' => 'required|in:rating,percentage,sentiment,boolean,free_text',
    'questions.*.options' => 'nullable|string'
]);

    // 1. Create Template
    $template = SurveyTemplates::create([
        'name' => $data['name'],
        'description' => $data['description'] ?? null,
        'intro_message' => $data['intro_message'] ?? null,
        'enterprise_id' => $user->enterprise_id,
    ]);

    // 2. Create Questions
    foreach ($data['questions'] as $index => $q) {

        /**
         * =====================================================
         * NORMALIZE OPTIONS SAFELY
         * =====================================================
         */
        $options = null;

        if (!empty($q['options']) && $q['type'] !== 'free_text') {

            $options = array_values(array_filter(array_map(
                fn($v) => trim($v),
                explode(',', $q['options'])
            )));

            // remove empty values
            if (empty($options)) {
                $options = null;
            }
        }

        Question::create([
            'survey_template_id' => $template->id,
            'question_text' => $q['text'],
            'question_type' => $q['type'],
            'question_order' => $index + 1,

            // stored as JSON array (important for consistency)
            'predefined_options' => $options ? json_encode($options) : null,

            'is_required' => true
        ]);
    }

    return redirect()->route('templates.index')
        ->with('success', 'Survey created successfully');
}
   public function edit(SurveyTemplates $template)
{
    $user = auth()->user();

    // 🔐 access control
    if ($user->group_id != 1 && $template->enterprise_id != $user->enterprise_id) {
        abort(403);
    }

    $template->load('questions');

    return view('templates.edit', compact('template'));
}

public function update(Request $request, SurveyTemplates $template)
{
    $user = auth()->user();

    // 🔐 access control
    if ($user->group_id != 1 && $template->enterprise_id != $user->enterprise_id) {
        abort(403);
    }

    $data = $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
        'intro_message' => 'nullable|string', // ✅ NEW FIELD
        'questions' => 'required|array',

        'questions.*.text' => 'required|string',
        'questions.*.type' => 'required|in:rating,percentage,sentiment,boolean,free_text',
        'questions.*.options' => 'nullable|string',
    ]);

    // 1. Update template
    $template->update([
        'name' => $data['name'],
        'description' => $data['description'] ?? null,
        'intro_message' => $data['intro_message'] ?? null, // ✅ SAVE IT
    ]);

    // 2. Delete old questions (clean rebuild approach)
    $template->questions()->delete();

    // 3. Re-create questions safely
    foreach ($data['questions'] as $index => $q) {

        /**
         * =====================================================
         * NORMALIZE OPTIONS (SAFE + CONSISTENT STORAGE)
         * =====================================================
         */
        $options = null;

        if (!empty($q['options']) && $q['type'] !== 'free_text') {

            $options = array_values(array_filter(array_map(
                fn($v) => trim($v),
                explode(',', $q['options'])
            )));

            if (empty($options)) {
                $options = null;
            }
        }

        $template->questions()->create([
            'question_text' => $q['text'],
            'question_type' => $q['type'],
            'question_order' => $index + 1,

            // ALWAYS store as JSON
            'predefined_options' => $options ? json_encode($options) : null,

            'is_required' => 1
        ]);
    }

    return redirect()->route('templates.index')
        ->with('success', 'Survey updated successfully');
}
    public function destroy(SurveyTemplates $template)
    {
        $this->authorizeAccess($template);

        $template->delete();

        return back()->with('success', 'Deleted');
    }

    private function authorizeAccess($template)
    {
        $user = auth()->user();

        if ($user->group_id != 1 &&
            $template->enterprise_id != $user->enterprise_id) {
            abort(403);
        }
    }
}