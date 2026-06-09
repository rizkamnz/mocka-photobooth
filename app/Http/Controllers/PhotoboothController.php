<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboothController extends Controller
{
    /**
     * Show the interactive photobooth camera page.
     */
    public function showBooth()
    {
        return view('photobooth.booth');
    }

    /**
     * Handle the photo upload from the camera (AJAX).
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|string', // Base64 data URL
            'title' => 'nullable|string|max:100',
            'filter_type' => 'nullable|string|max:50',
            'is_public' => 'nullable',
        ]);

        $imageData = $request->input('image');
        $title = $request->input('title') ?: 'Koleksi Vintage ' . date('d/m/Y H:i');
        $filterType = $request->input('filter_type') ?: 'none';
        
        // Handle boolean values sent as string or boolean
        $isPublic = true;
        if ($request->has('is_public')) {
            $val = $request->input('is_public');
            $isPublic = ($val === 'false' || $val === '0' || $val === 0 || $val === false) ? false : true;
        }

        try {
            // Check if string contains base64 indicator
            if (!str_contains($imageData, ';base64,')) {
                return response()->json(['success' => false, 'message' => 'Format data gambar tidak valid.'], 400);
            }

            // Extract content and extension
            $imageInfo = explode(";base64,", $imageData);
            $imageTypeInfo = explode("image/", $imageInfo[0]);
            $imageType = $imageTypeInfo[1] ?? 'png';
            $imageContent = base64_decode($imageInfo[1]);
            
            // Set filename and path
            $filename = 'vintage_' . Str::random(12) . '_' . time() . '.' . $imageType;
            $path = 'photos/' . $filename;
            
            // Ensure folder exists and write file
            Storage::disk('public')->put($path, $imageContent);
            
            // Save database record
            $photo = Photo::create([
                'user_id' => Auth::id(), // Will be null if anonymous
                'title' => $title,
                'filepath' => 'storage/' . $path,
                'filter_type' => $filterType,
                'likes' => 0,
                'is_public' => $isPublic,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto vintage berhasil diunggah!',
                'photo' => $photo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan foto: ' . $e->getMessage()
            ], 500);
        }
    }
}
