<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    /**
     * Update general settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'phone_masking_enabled' => 'nullable|in:0,1',
            'broker_profile_editing_enabled' => 'nullable|in:0,1',
        ]);

        if ($request->has('phone_masking_enabled')) {
            GeneralSetting::setValue('phone_masking_enabled', $request->phone_masking_enabled ? '1' : '0');
        }

        if ($request->has('broker_profile_editing_enabled')) {
            GeneralSetting::setValue('broker_profile_editing_enabled', $request->broker_profile_editing_enabled ? '1' : '0');
        }

        return redirect()->route('admin.color-settings.index')
            ->with('success', 'General settings updated successfully!');
    }
}
