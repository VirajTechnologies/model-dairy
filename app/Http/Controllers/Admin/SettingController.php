<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'gstin' => ['nullable', 'string', 'max:40'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'receipt_prefix' => ['required', 'string', 'max:40'],
            'paper_width' => ['required', 'in:58mm,80mm'],
            'footer_note' => ['nullable', 'string', 'max:160'],
        ]);

        Setting::putMany($data);
        AuditLog::record('Updated Settings', 'Receipt', 'Company and printer settings saved');

        return back()->with('success', 'Company & thermal receipt settings saved!');
    }
}
