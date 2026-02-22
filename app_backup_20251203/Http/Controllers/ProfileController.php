<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Broker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show profile edit form.
     */
    public function edit()
    {
        $user = auth()->user();
        
        // Get broker info if user is a broker
        $broker = null;
        if ($user->isBroker() && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
        }
        
        return view('profile.edit', compact('user', 'broker'));
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        
        $rules = [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // PIN update rules - require current PIN verification if changing PIN
        if ($request->filled('new_pin')) {
            // If user has a PIN, require current PIN for verification
            if (!empty($user->pin)) {
                $rules['current_pin'] = 'required|string';
            }
            $rules['new_pin'] = 'required|string|min:4|max:10';
            $rules['new_pin_confirmation'] = 'required|string|same:new_pin';
        }

        // Add broker-specific fields if user is a broker
        if ($user->isBroker() && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
            if ($broker) {
                if ($broker->registration_type === 'firm') {
                    $rules['logo'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
                } else {
                    $rules['photo'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
                }
            }
        }

        $validated = $request->validate($rules);

        // Verify current PIN if user is trying to change PIN and has a PIN set
        if ($request->filled('new_pin') && !empty($user->pin)) {
            if ($request->input('current_pin') !== $user->pin) {
                return back()
                    ->withErrors(['current_pin' => 'Current PIN is incorrect.'])
                    ->withInput();
            }
        }

        // Update user profile
        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }
        
        if (isset($validated['email'])) {
            $user->email = $validated['email'];
        }
        
        // Update PIN if new PIN is provided
        if ($request->filled('new_pin')) {
            $user->pin = $validated['new_pin'];
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists('profiles/' . $user->profile_picture)) {
                Storage::disk('public')->delete('profiles/' . $user->profile_picture);
            }
            
            $image = $request->file('profile_picture');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('profiles', $filename, 'public');
            $user->profile_picture = $filename;
        }

        $user->save();

        // Update broker logo/photo if user is a broker
        if ($user->isBroker() && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
            if ($broker) {
                if ($request->hasFile('logo') && $broker->registration_type === 'firm') {
                    // Delete old logo if exists
                    if ($broker->logo && Storage::disk('public')->exists('brokers/logos/' . $broker->logo)) {
                        Storage::disk('public')->delete('brokers/logos/' . $broker->logo);
                    }
                    
                    $image = $request->file('logo');
                    $filename = 'broker_' . $broker->id . '_logo_' . time() . '.' . $image->getClientOriginalExtension();
                    $image->storeAs('brokers/logos', $filename, 'public');
                    $broker->logo = $filename;
                    $broker->save();
                }
                
                if ($request->hasFile('photo') && $broker->registration_type === 'individual') {
                    // Delete old photo if exists
                    if ($broker->photo && Storage::disk('public')->exists('brokers/photos/' . $broker->photo)) {
                        Storage::disk('public')->delete('brokers/photos/' . $broker->photo);
                    }
                    
                    $image = $request->file('photo');
                    $filename = 'broker_' . $broker->id . '_photo_' . time() . '.' . $image->getClientOriginalExtension();
                    $image->storeAs('brokers/photos', $filename, 'public');
                    $broker->photo = $filename;
                    $broker->save();
                }
            }
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}
