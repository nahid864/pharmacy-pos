<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(session('user_id'));
        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(session('user_id'));

        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'mobile_no'     => 'nullable|string|max:30',
            'email'         => 'required|email|unique:tbl_info_user,email,' . $user->id,
            'address'       => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profilePhoto = $user->profile_photo;

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $file     = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('profile-photos', $filename, 'public');
            $profilePhoto = 'profile-photos/' . $filename;
        }

        $user->update([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'mobile_no'     => $request->mobile_no,
            'email'         => $request->email,
            'address'       => $request->address,
            'profile_photo' => $profilePhoto,
        ]);

        session([
            'user_name'  => trim($user->first_name . ' ' . $user->last_name),
            'user_email' => $user->email,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'module'  => 'Profile',
            'action'  => 'Updated',
            'item'    => $user->first_name . ' ' . $user->last_name,
            'details' => 'Profile details updated.',
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $user = User::findOrFail(session('user_id'));

        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|min:8|confirmed',
            'new_password_confirmation' => 'required',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.'])
                         ->withInput();
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        ActivityLog::create([
            'user_id' => $user->id,
            'module'  => 'Profile',
            'action'  => 'Password Changed',
            'item'    => $user->first_name . ' ' . $user->last_name,
            'details' => 'Password changed via profile page.',
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
