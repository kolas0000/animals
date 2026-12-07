<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\RequestShelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function ShowReviews()
    {
        $Reviews = Review::where('user_id', Auth::id())
            ->with('requestShelter.animal')
            ->get();

        return view('profile.user.reviews', ['Reviews' => $Reviews]);
    }

    public function index()
    {
        $reviews = Review::with(['user', 'requestShelter.animal'])
            ->whereHas('requestShelter.animal.shelter', function ($query) {
                $query->where('owner_id', Auth::id());
            })
            ->get();
        $allProgress = 0;
        $maxProgress = 0;
        foreach ($reviews as $review) {
            $allProgress += $review->grade;
            $maxProgress += 5;
        }

        if ($maxProgress != 0) {
            $allProgress = round(($allProgress / $maxProgress) * 100);
        }

        return view('profile.shalter.reviews', ['reviews' => $reviews, 'allProgress' => $allProgress]);
    }

    public function showCreateReview(int $id)
    {
        $application = RequestShelter::with(['status', 'animal'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('profile.user.createReview', ['application' => $application]);
    }

    public function CreateReview(Request $request)
    {
        $data = $request->validate([
            'id_request' => ['required', 'integer', 'exists:request_shelters,id', 'unique:reviews,RequestShelter_id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'desc' => ['required', 'string'],
        ]);

        $application = RequestShelter::with('status')
            ->where('user_id', Auth::id())
            ->findOrFail($data['id_request']);

        Review::create([
            'desc' => $data['desc'],
            'grade' => $data['rating'],
            'user_id' => Auth::id(),
            'RequestShelter_id' => $application->id,
        ]);

        return redirect()->route('profile.user.reviews');
    }
}
