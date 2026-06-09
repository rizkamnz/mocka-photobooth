<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display the public vintage photo gallery.
     */
    public function index()
    {
        $photos = Photo::with('user')
            ->where('is_public', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('gallery.index', compact('photos'));
    }

    /**
     * Increment the likes count of a photo via AJAX.
     */
    public function like($id)
    {
        try {
            $photo = Photo::findOrFail($id);
            $photo->increment('likes');

            return response()->json([
                'success' => true,
                'likes' => $photo->likes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memberikan apresiasi.'
            ], 500);
        }
    }

    /**
     * Delete the specified photo.
     */
    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);

        // Access control: only admin or owner can delete
        if (!Auth::check() || (Auth::user()->role !== 'admin' && Auth::id() !== $photo->user_id)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak untuk menghapus foto ini.');
        }

        try {
            // Delete actual file from storage
            $cleanPath = str_replace('storage/', '', $photo->filepath);
            if (Storage::disk('public')->exists($cleanPath)) {
                Storage::disk('public')->delete($cleanPath);
            }

            $photo->delete();
            return redirect()->back()->with('success', 'Foto vintage berhasil dihapus dari galeri.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus foto: ' . $e->getMessage());
        }
    }
}
