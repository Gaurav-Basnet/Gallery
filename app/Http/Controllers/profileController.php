<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Hash;
use Illuminate\Http\Request;
use App\Models\User;

class profileController extends Controller
{
    public function send()
    {
        $user = auth()->user(); // Get the currently authenticated user

        // Fetch all media uploaded by this user
        $medias = Media::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate media statistics
        $totalFiles = $medias->count();
        $totalStorage = $medias->sum('size'); // Assuming your Media model has a 'size' column

        // Convert to human-readable format
        $storageReadable = $this->formatBytes($totalStorage);

    
        // Get the largest file
        $largestFile = $medias->sortByDesc('size')->first();
        $largestFileReadable = $largestFile ? $this->formatBytes($largestFile->size) : 'N/A';

        return view('profile', compact(
            'user',
            'medias',
            'totalFiles',
            'totalStorage',
            'storageReadable',
          
            'largestFile',
            'largestFileReadable'
        ));
    }

    // Helper function to format bytes
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }


    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // one lowercase
                'regex:/[A-Z]/',      // one uppercase
                'regex:/[0-9]/',      // one digit
                'regex:/[@$!%*#?&]/', // one special char
                'confirmed'           // matches confirmation field
            ]
        ]);

        $admin = auth()->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return back()->with('success', 'Password updated successfully');
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $admin = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,

        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;

        $admin->save();

        return back()->with('success', 'Profile updated successfully!');
    }

}
