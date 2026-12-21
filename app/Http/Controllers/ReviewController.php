<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application)
    {
        if ((string) $application->{config('site.application.user_fk')} !== (string) $request->user()->getKey()) {
            abort(403, 'Это чужая заявка.');
        }

        if (! $application->canReview()) {
            return back()->withErrors(['review' => 'Отзыв можно оставить один раз и после смены статуса.']);
        }

        $data = $request->validate([
            'text' => ['required', 'string', 'min:10', 'max:' . (int) config('site.review.max', 255)],
        ]);

        $review = new Review();
        $review->{config('site.review.application_fk')} = $application->getKey();
        $review->{config('site.review.text')} = $data['text'];
        if (config('site.review.date')) {
            $review->{config('site.review.date')} = now();
        }
        $review->save();

        return back()->with('success', 'Спасибо, отзыв сохранён.');
    }
}
