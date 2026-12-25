<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTrigger;
use App\Models\SurveyCampaign;

class DataTriggerController extends Controller
{
    /**
     * =========================
     * INDEX
     * =========================
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = DataTrigger::query();

        // 🔒 enterprise isolation
        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        // 🏢 admin enterprise filter
        if ($user->group_id == 1 && $request->filled('enterprise_id')) {
            $query->where('enterprise_id', $request->enterprise_id);
        }

        // 🔎 search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // ⚡ status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // 📅 date filter
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [
                $request->from . ' 00:00:00',
                $request->to . ' 23:59:59'
            ]);
        }

        $triggers = $query->latest()->get();

        $enterprises = [];

        if ($user->group_id == 1) {
            $enterprises = \App\Models\Enterprises::all();
        }

        return view('triggers.index', compact('triggers', 'enterprises'));
    }

    /**
     * =========================
     * SHOW (FIXED)
     * =========================
     */
    public function show($id)
    {
        $user = auth()->user();

        $trigger = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->where('id', $id) // ✅ FIXED
            ->firstOrFail();

        // load campaigns under trigger
        $campaigns = SurveyCampaign::where('data_trigger_id', $trigger->id)->get();

        return view('triggers.show', compact('trigger', 'campaigns'));
    }

    /**
     * =========================
     * STORE
     * =========================
     */
    public function store(Request $request)
{
    $user = auth()->user();

    $data = $request->validate([
        'name' => 'required|string',
        'source_type' => 'required|in:mysql_local,mysql_external,file,form',
        'csv_file' => 'nullable|file|mimes:csv,xlsx,xls|max:10240',
    ]);

    $config = $this->buildConfig($request);

    /**
     * ==============================
     * HANDLE FILE UPLOAD
     * ==============================
     */
    if ($request->hasFile('csv_file')) {

        $file = $request->file('csv_file');

        $path = $file->store('triggers', 'public');

        $config['file_path'] = $path;

        // OPTIONAL: store column mapping safely
        $config['phone_column'] = $request->input('file_phone_col', 'phone');
        $config['email_column'] = $request->input('file_email_col', 'email');
    }

    DataTrigger::create([
        'name' => $data['name'],
        'source_type' => $data['source_type'],
        'source_config' => $config,
        'enterprise_id' => $user->enterprise_id,
        'is_active' => 1,
    ]);

    return redirect()->route('triggers.index')
        ->with('success', 'Trigger created successfully');
}
    /**
     * =========================
     * EDIT
     * =========================
     */
    public function edit($id)
    {
        $user = auth()->user();

        $trigger = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->where('id', $id)
            ->firstOrFail();

        $campaigns = SurveyCampaign::where('data_trigger_id', $trigger->id)->get();

        return view('triggers.edit', compact('trigger', 'campaigns'));
    }

    /**
     * =========================
     * UPDATE
     * =========================
     */
    public function update(Request $request, $id)
{
    $user = auth()->user();

    $trigger = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
            $q->where('enterprise_id', $user->enterprise_id);
        })
        ->where('id', $id)
        ->firstOrFail();

    $data = $request->validate([
        'name' => 'required|string',
        'source_type' => 'required|in:mysql_local,mysql_external,file,form',
        'csv_file' => 'nullable|file|mimes:csv,xlsx,xls|max:10240',
    ]);

    $config = $this->buildConfig($request);

    /**
     * =====================================================
     * HANDLE FILE UPLOAD (IMPORTANT FIX)
     * =====================================================
     */
    if ($request->hasFile('csv_file')) {

        // OPTIONAL: delete old file if exists
        if (!empty($trigger->source_config['file_path'] ?? null)) {

            $oldPath = storage_path('app/public/' . $trigger->source_config['file_path']);

            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $file = $request->file('csv_file');

        $path = $file->store('triggers', 'public');

        $config['file_path'] = $path;
    }

    /**
     * =====================================================
     * ENSURE COLUMN MAPPINGS ALWAYS EXIST
     * =====================================================
     */
    if ($request->source_type === 'mysql_local') {

        $config['query'] = $request->input('query');

        $config['phone_column'] = $request->input('phone_column', 'phone');
        $config['email_column'] = $request->input('email_column', 'email');
        $config['name_column']  = $request->input('name_column', 'name');
    }

    if ($request->source_type === 'file') {

        $config['phone_column'] = $request->input('file_phone_col', 'phone');
        $config['email_column'] = $request->input('file_email_col', 'email');
        $config['name_column']  = $request->input('file_name_col', 'name');
    }

    if ($request->source_type === 'mysql_external') {

        $config['ext_query'] = $request->input('ext_query');
    }

    if ($request->source_type === 'form') {

        $config['manual_recipients'] = $request->input('manual_recipients');
    }

    /**
     * =====================================================
     * UPDATE TRIGGER
     * =====================================================
     */
    $trigger->update([
        'name' => $data['name'],
        'source_type' => $data['source_type'],
        'source_config' => $config,
    ]);

    return redirect()->route('triggers.index')
        ->with('success', 'Trigger updated successfully');
}

    /**
     * =========================
     * TOGGLE
     * =========================
     */
    public function toggle($id)
    {
        $user = auth()->user();

        $trigger = DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->where('id', $id)
            ->firstOrFail();

        $trigger->is_active = !$trigger->is_active;
        $trigger->save();

        return response()->json(['status' => 'success']);
    }

    /**
     * =========================
     * DELETE
     * =========================
     */
    public function destroy($id)
    {
        $user = auth()->user();

        DataTrigger::when($user->group_id != 1, function ($q) use ($user) {
                $q->where('enterprise_id', $user->enterprise_id);
            })
            ->where('id', $id)
            ->delete();

        return response()->json(['status' => 'success']);
    }

    /**
     * =========================
     * CONFIG BUILDER
     * =========================
     */
    private function buildConfig(Request $request)
    {
        switch ($request->source_type) {

            case 'mysql_local':
                return [
                    'query' => $request->local_query,
                    'phone_column' => $request->phone_column ?? 'phone',
                    'email_column' => $request->email_column ?? 'email',
                ];

            case 'mysql_external':
                return [
                    'host' => $request->ext_host,
                    'port' => $request->ext_port ?? 3306,
                    'database' => $request->ext_dbname,
                    'username' => $request->ext_user,
                    'password' => $request->ext_pass,
                    'query' => $request->ext_query,
                    'phone_column' => $request->ext_phone_col ?? 'phone',
                    'email_column' => $request->ext_email_col ?? 'email',
                ];

            case 'file':
                return [
                    'file_path' => $request->file('csv_file')?->store('triggers'),
                    'phone_column' => $request->file_phone_col ?? 'phone',
                    'email_column' => $request->file_email_col ?? 'email',
                ];

            case 'form':
                return [
                    'manual_recipients' => $request->manual_recipients,
                ];

            default:
                return [];
        }
    }
}