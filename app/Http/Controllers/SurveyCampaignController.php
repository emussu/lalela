<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\SurveyCampaign;
use App\Models\SurveyTemplates;
use App\Models\DataTrigger;
use Illuminate\Http\Request;
use App\Models\Recipient;
use App\Services\SurveyEngineService;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Illuminate\Support\Collection;
use App\Services\CampaignExecutionService;
use Carbon\Carbon;

class SurveyCampaignController extends Controller
{
    // =========================
    // INDEX (LIST)
    // =========================
  public function index(Request $request)
{
    $user = auth()->user();

    $query = SurveyCampaign::with(['template', 'datatrigger']);

    // ?? enterprise isolation
    if ($user->group_id != 1) {
        $query->where('enterprise_id', $user->enterprise_id);
    }

    // ?? search
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // ?? status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // ?? survey filter
    if ($request->filled('survey_id')) {
        $query->where('survey_template_id', $request->survey_id);
    }

    // ?? trigger filter (NEW)
    if ($request->filled('trigger_id')) {
        $query->where('data_trigger_id', $request->trigger_id);
    }

    // ?? date range
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    // ?? admin enterprise filter
    if ($user->group_id == 1 && $request->filled('enterprise_id')) {
        $query->where('enterprise_id', $request->enterprise_id);
    }

  $campaigns = $query->latest()->paginate(5)->withQueryString();

    $surveys = SurveyTemplates::when($user->group_id != 1, function ($q) use ($user) {
        $q->where('enterprise_id', $user->enterprise_id);
    })->get();

    $triggers = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
        $q->where('enterprise_id', $user->enterprise_id);
    })->get();

    return view('campaigns.index', compact('campaigns', 'surveys', 'triggers'));
}
    // =========================
    // STORE (CREATE)
    // =========================
  public function store(Request $request)
{
    $user = auth()->user();

  $data = $request->validate([
    'name' => 'required|string',
    'survey_id' => 'required|exists:survey_templates,id',
    'data_trigger_id' => 'required|exists:data_triggers,id',
    'channel_sequence' => 'nullable',

    'schedule_type' => 'required|in:once,daily,weekly,monthly',
    'start_date' => 'nullable|date',
    'end_date' => 'nullable|date|after_or_equal:start_date',

    'email_subject' => 'nullable|string',
    'email_title' => 'nullable|string',
    'email_description' => 'nullable|string',
    'email_image' => 'nullable|file|mimes:jpg,jpeg,png',

      // ? NEW
        'competitors' => 'nullable|string',
]);

    $channels = json_decode($request->channel_sequence, true);

    if (!is_array($channels)) {
        $channels = ['sms','whatsapp','email'];
    }
 /**
     * ==========================
     * COMPETITORS (SAFE PARSE)
     * ==========================
     */
    $competitors = [];

    if (!empty($request->competitors)) {

        $decoded = json_decode($request->competitors, true);

        if (is_array($decoded)) {
            $competitors = $decoded;
        } else {
            // fallback: comma-separated string
            $competitors = array_values(array_filter(array_map('trim', explode(',', $request->competitors))));
        }
    }

    $imagePath = null;

    if ($request->hasFile('email_image')) {
        $imagePath = $request->file('email_image')->store('campaign_emails', 'public');
    }

  SurveyCampaign::create([
    'name' => $data['name'],
    'survey_template_id' => $data['survey_id'],
    'data_trigger_id' => $data['data_trigger_id'],
    'enterprise_id' => $user->enterprise_id,
    'status' => 'draft',
    'channel_sequence' => json_encode($channels),

     'competitors' => $competitors,

    'schedule_type' => $data['schedule_type'],
    'start_date' => $data['start_date'] ?? null,
    'end_date' => $data['end_date'] ?? null,

    'email_subject' => $data['email_subject'] ?? null,
    'email_title' => $data['email_title'] ?? null,
    'email_description' => $data['email_description'] ?? null,
    'email_image' => $imagePath,

    'total_recipients' => 0,
    'completed_count' => 0,
]);

    return redirect()->route('campaigns.index')
        ->with('success', 'Campaign created successfully');
}
    // =========================
    // SHOW (VIEW SINGLE CAMPAIGN)
    // =========================
    public function show($id)
    {
        $user = auth()->user();

        $query = SurveyCampaign::with(['template.questions']);

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $campaign = $query->where('id', $id)->firstOrFail();

        return view('campaigns.show', compact('campaign'));
    }

    // =========================
    // EDIT (LOAD FORM)
    // =========================
  public function edit($id)
{
    $user = auth()->user();

    $query = SurveyCampaign::with(['template', 'datatrigger']);

    if ($user->group_id != 1) {
        $query->where('enterprise_id', $user->enterprise_id);
    }

    $campaign = $query->where('id', $id)->firstOrFail();

    /**
     * =====================================================
     * SAFE NORMALIZATION (IMPORTANT FOR EDIT FORM)
     * =====================================================
     */

    // channels
    $campaign->channel_sequence = is_array($campaign->channel_sequence)
        ? $campaign->channel_sequence
        : json_decode($campaign->channel_sequence, true) ?? ['sms', 'whatsapp', 'email'];

    // competitors
    $campaign->competitors = is_array($campaign->competitors)
        ? $campaign->competitors
        : json_decode($campaign->competitors, true) ?? [];

    /**
     * =====================================================
     * DROPDOWNS
     * =====================================================
     */
    $surveys = SurveyTemplates::when($user->group_id != 1, function ($q) use ($user) {
        $q->where('enterprise_id', $user->enterprise_id);
    })->get();

    $triggers = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
        $q->where('enterprise_id', $user->enterprise_id);
    })->get();

    return view('campaigns.edit', compact(
        'campaign',
        'surveys',
        'triggers'
    ));
}
    // =========================
    // UPDATE
    // =========================
public function update(Request $request, $id)
{
    $user = auth()->user();

    $query = SurveyCampaign::query();

    if ($user->group_id != 1) {
        $query->where('enterprise_id', $user->enterprise_id);
    }

    $campaign = $query->where('id', $id)->firstOrFail();

    $data = $request->validate([
        'name' => 'required|string',
        'survey_id' => 'required|exists:survey_templates,id',
        'data_trigger_id' => 'required|exists:data_triggers,id',
        'status' => 'required|in:draft,active,paused,completed',
        'channel_sequence' => 'nullable',

        'schedule_type' => 'required|in:once,daily,weekly,monthly',
'start_date' => 'nullable|date',
'end_date' => 'nullable|date|after_or_equal:start_date',

        // EMAIL FIELDS
        'email_subject' => 'nullable|string',
        'email_title' => 'nullable|string',
        'email_description' => 'nullable|string',
        'email_image' => 'nullable|image|max:2048',
    ]);

    /**
     * =====================================================
     * CHANNEL PARSING
     * =====================================================
     */
    $channels = json_decode($request->channel_sequence, true);

    if (is_string($channels)) {
        $channels = json_decode($channels, true);
    }

    if (!is_array($channels) || empty($channels)) {
        $channels = ['sms', 'whatsapp', 'email'];
    }

    $channels = array_values(array_unique(array_filter($channels)));
 /**
     * =====================================================
     * COMPETITORS PARSING (NEW)
     * =====================================================
     */
    $competitors = $campaign->competitors ?? [];

    if ($request->filled('competitors')) {

        $decoded = json_decode($request->competitors, true);

        if (is_array($decoded)) {
            $competitors = $decoded;
        } else {
            $competitors = array_values(
                array_filter(
                    array_map('trim', explode(',', $request->competitors))
                )
            );
        }
    }

    /**
     * =====================================================
     * EMAIL IMAGE UPLOAD
     * =====================================================
     */
    $emailImagePath = $campaign->email_image;

    if ($request->hasFile('email_image')) {
        $file = $request->file('email_image');
        $emailImagePath = $file->store('campaign_emails', 'public');
    }

    /**
     * =====================================================
     * UPDATE CAMPAIGN
     * =====================================================
     */
    $campaign->update([
        'name' => $data['name'],
        'survey_template_id' => $data['survey_id'],
        'data_trigger_id' => $data['data_trigger_id'],
        'status' => $data['status'],
        'channel_sequence' => json_encode($channels),

         // ? NEW FIELD
        'competitors' => $competitors,

        'schedule_type' => $data['schedule_type'],
'start_date' => $data['start_date'] ?? null,
'end_date' => $data['end_date'] ?? null,

        // EMAIL CONTENT
        'email_subject' => $data['email_subject'] ?? null,
        'email_title' => $data['email_title'] ?? null,
        'email_description' => $data['email_description'] ?? null,
        'email_image' => $emailImagePath,
    ]);

    return redirect()
        ->route('campaigns.index')
        ->with('success', 'Campaign updated successfully');
}

    // =========================
    // DELETE (OPTIONAL)
    // =========================
    public function destroy($id)
    {
        $user = auth()->user();

        $query = SurveyCampaign::query();

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $campaign = $query->where('id', $id)->firstOrFail();

        $campaign->delete();

        return back()->with('success', 'Campaign deleted');
    }


public function run($id, CampaignExecutionService $service)
{
    Log::info("?? Manual campaign run triggered", [
        'campaign_id' => $id,
        'user_id' => auth()->id()
    ]);

    $result = $service->run($id, false);

    Log::info("?? Campaign run completed", [
        'campaign_id' => $id,
        'result' => $result
    ]);

    return back()->with('success', 'Campaign started successfully.');
}
public function stop($id, CampaignExecutionService $service)
{
    Log::warning("? Campaign stop triggered", [
        'campaign_id' => $id,
        'user_id' => auth()->id()
    ]);

    try {

        $service->stopCampaign($id);

        Log::info("?? Campaign stopped successfully", [
            'campaign_id' => $id
        ]);

        return back()->with('success', 'Campaign stopped successfully.');

    } catch (\Throwable $e) {

        Log::error("? Campaign stop failed", [
            'campaign_id' => $id,
            'error' => $e->getMessage()
        ]);

        return back()->with('error', 'Failed to stop campaign.');
    }
}

}