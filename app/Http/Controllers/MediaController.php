<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Auth;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        try {
            // Validate files
            $request->validate([
                'files.*' => 'required|mimes:jpg,jpeg,png,mp4|max:5242880' // ~5GB per file (adjust if needed)
            ]);

            if (!$request->hasFile('files')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No files uploaded.'
                ], 400);
            }

            $uploadedMedias = [];
            $duplicates = [];

            foreach ($request->file('files') as $file) {
                // Check if a media with same name and size exists for this user
                $exists = Media::where('name', $file->getClientOriginalName())
                    ->where('size', $file->getSize())
                    ->where('user_id', Auth::id())
                    ->exists();

                if ($exists) {
                    $duplicates[] = $file->getClientOriginalName();
                    continue; // skip this file
                }

                // Store file
                $path = $file->store('uploads', 'public');

                // Create media record
                $media = Media::create([
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'type' => str_starts_with($file->getMimeType(), 'image') ? 'image' : 'video',
                    'user_id' => Auth::id(),
                ]);

                $uploadedMedias[] = $media;
            }

            if (!empty($duplicates)) {
                return response()->json([
                    'success' => false,
                    'message' => 'The following files already exist: ' . implode(', ', $duplicates),
                    'uploaded' => $uploadedMedias
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Files uploaded successfully.',
                'medias' => $uploadedMedias
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // General server errors
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }



    public function checkDuplicates(Request $request)
    {
        $duplicates = [];

        if ($request->has('names') && $request->has('sizes')) {
            $names = $request->names;
            $sizes = $request->sizes;

            for ($i = 0; $i < count($names); $i++) {
                $exists = Media::where('name', $names[$i])
                    ->where('size', $sizes[$i])
                    ->where('user_id', Auth::id())
                    ->exists();

                if ($exists) {
                    $duplicates[] = $names[$i];
                }
            }
        }

        return response()->json([
            'duplicates' => $duplicates
        ]);
    }


    public function getUserMedia(Request $request)
    {
        // Fetch media uploaded by the currently logged-in user
        $userId = Auth::id();
        $medias = Media::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('maingallery', compact('medias'));
    }
}




