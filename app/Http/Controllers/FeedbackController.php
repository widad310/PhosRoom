<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('users.feedbacks.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|min:5',
            'email' => 'nullable|email',
            'name' => 'nullable|string|max:255',
            'rating' => 'nullable|integer|between:1,5',
        ]);

        Feedback::create($request->only('name', 'email', 'message', 'rating'));

        return redirect()->back()->with('success', 'Merci pour votre feedback !');
    }
}
