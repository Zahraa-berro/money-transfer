<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Fetch feedback for the logged user (optional for AJAX)
    public function getFeedback(Request $request)
    {
        $feedback = Feedback::where('user_id', Auth::id())->first();

        return response()->json([
            'exists' => $feedback ? true : false,
            'feedback' => $feedback
        ]);
    }

    // Store or update feedback
    public function store(Request $request)
    {
        $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'description' => 'nullable|string|max:500'
        ]);

        $feedback = Feedback::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'rate' => $request->rate,
                'description' => $request->description ?? ''
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Feedback saved successfully.',
            'data' => $feedback
        ]);
    }
}