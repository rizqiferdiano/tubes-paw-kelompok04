<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Halaman riwayat & ringkasan ulasan
    public function index()
    {
        $reviews = Review::with(['user', 'service', 'booking'])
            ->latest()
            ->paginate(10);

        $totalReviews = Review::count();
        $averageRating = round(Review::avg('rating') ?? 0, 1);

        return view('reviews.index', compact('reviews', 'totalReviews', 'averageRating'));
    }

    // Form beri ulasan setelah pesanan selesai
    public function create(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if(strtolower($booking->status) !== 'selesai', 403, 'Pesanan belum selesai.');

        $existingReview = Review::where('booking_id', $booking->id)->first();
        if ($existingReview) {
            return redirect()->route('reviews.index')
                ->with('info', 'Pesanan ini sudah pernah diulas.');
        }

        return view('reviews.create', compact('booking'));
    }

    // Simpan ulasan ke database
    public function store(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        abort_if(strtolower($booking->status) !== 'selesai', 403, 'Pesanan belum selesai.');

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id'    => Auth::id(),
                'service_id' => $booking->service_id,
                'rating'     => $validated['rating'],
                'comment'    => $validated['comment'] ?? null,
            ]
        );

        return redirect()->route('reviews.index')
            ->with('success', 'Terima kasih, ulasan berhasil disimpan!');
    }

    // Hapus ulasan (pemilik atau admin)
    public function destroy(Review $review)
    {
        abort_if($review->user_id !== Auth::id() && (Auth::user()->role ?? null) !== 'admin', 403);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
