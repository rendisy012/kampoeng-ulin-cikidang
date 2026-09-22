<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class UserReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required',
            'villa_id'       => 'required',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'required|string|max:1000',
            'photos.*'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Maks 5MB per foto
            'videos.*'       => 'nullable|mimetypes:video/mp4,video/quicktime,video/webm|max:51200', // Maks 50MB per video
        ]);

        // 1. Simpan Foto (jika ada)
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('reviews/photos', 'public');
            }
        }

        // 2. Simpan Video (jika ada)
        $videoPaths = [];
        if ($request->hasFile('videos')) {
            foreach ($request->file('videos') as $video) {
                $videoPaths[] = $video->store('reviews/videos', 'public');
            }
        }

        // 3. Simpan ke Database
        Review::create([
            'user_id'        => auth()->id(),
            'reservation_id' => $request->reservation_id,
            'villa_id'       => $request->villa_id,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            'photos'         => !empty($photoPaths) ? $photoPaths : null,
            'videos'         => !empty($videoPaths) ? $videoPaths : null,
        ]);

        return back()->with('success', 'Terima kasih, ulasan Anda berhasil dikirim!');
    }
}