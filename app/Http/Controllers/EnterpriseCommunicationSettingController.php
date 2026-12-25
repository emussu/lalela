<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EnterpriseCommunicationSetting;
use Illuminate\Support\Facades\Auth;

class EnterpriseCommunicationSettingController extends Controller
{
    /**
     * =====================================================
     * INDEX (ADMIN sees all, ENTERPRISE sees only theirs)
     * =====================================================
     */
    public function index()
    {
        $user = Auth::user();

        $query = EnterpriseCommunicationSetting::with('enterprise');

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $settings = $query->get();

        return view('config.index', compact('settings'));
    }

    /**
     * CREATE FORM
     */
    public function create()
    {
        return view('config.create');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'enterprise_id' => 'required|exists:enterprises,id',

            'sms_sender' => 'nullable|string',

            'whatsapp_token' => 'nullable|string',
            'whatsapp_phone_number_id' => 'nullable|string',
            'whatsapp_api_version' => 'nullable|string',

            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|integer',
            'smtp_user' => 'nullable|string',
            'smtp_pass' => 'nullable|string',
            'smtp_from' => 'nullable|string',
            'mail_from_name' => 'nullable|string',
        ]);

        // 🔒 force enterprise restriction
        if ($user->group_id != 1) {
            $data['enterprise_id'] = $user->enterprise_id;
        }

        EnterpriseCommunicationSetting::updateOrCreate(
            ['enterprise_id' => $data['enterprise_id']],
            $data
        );

        return redirect()->route('config.index')
            ->with('success', 'Settings saved successfully');
    }

    /**
     * EDIT
     */
    public function edit($id)
    {
        $user = Auth::user();

        $query = EnterpriseCommunicationSetting::query();

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $setting = $query->findOrFail($id);

        return view('config.edit', compact('setting'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $query = EnterpriseCommunicationSetting::query();

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $setting = $query->findOrFail($id);

        $data = $request->validate([
            'sms_sender' => 'nullable|string',

            'whatsapp_token' => 'nullable|string',
            'whatsapp_phone_number_id' => 'nullable|string',
            'whatsapp_api_version' => 'nullable|string',

            'smtp_host' => 'nullable|string',
            'smtp_port' => 'nullable|integer',
            'smtp_user' => 'nullable|string',
            'smtp_pass' => 'nullable|string',
            'smtp_from' => 'nullable|string',
            'mail_from_name' => 'nullable|string',
        ]);

        $setting->update($data);

        return redirect()->route('config.index')
            ->with('success', 'Settings updated successfully');
    }

    /**
     * DELETE
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $query = EnterpriseCommunicationSetting::query();

        if ($user->group_id != 1) {
            $query->where('enterprise_id', $user->enterprise_id);
        }

        $setting = $query->findOrFail($id);

        $setting->delete();

        return back()->with('success', 'Deleted successfully');
    }
}