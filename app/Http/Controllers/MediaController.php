<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
        $query = $request->input('query');
        $filter = $request->input('filter');
        $year = $request->input('year');

        $medias = Media::where('user_id', auth()->id())
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->when($filter, function ($q) use ($filter) {
                if ($filter === 'image') {
                    $q->where('type', 'image');
                } elseif ($filter === 'video') {
                    $q->where('type', 'video');
                }
            })
            ->when($year, function ($q) use ($year) {
                $q->whereYear('created_at', $year);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(60)
            ->withQueryString();

        // Correct counts (filtered by user_id as well for accuracy)
        $totalImages = Media::where('user_id', auth()->id())->where('type', 'like', 'image%')->count();
        $totalVideos = Media::where('user_id', auth()->id())->where('type', 'like', 'video%')->count();
        $totalMedia = Media::where('user_id', auth()->id())->count();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.media-cards', compact('medias'))->render(),
                'pagination' => (string) $medias->links()
            ]);
        }

        return view('maingallery', compact('medias', 'totalImages', 'totalVideos', 'totalMedia', 'year'));
    }



    // MediaController.php
    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        if (Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }


        $media->delete();

        return redirect()->back()->with('success', 'File deleted successfully.');
    }



    // Update file name
    public function update(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Find the media record
        $media = Media::findOrFail($id);

        // Update the name
        $media->name = $request->name;
        $media->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'File name updated successfully!');
    }


}




