<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Knowledge;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Knowledge $knowledge)
    {
        $request->validate([
            'komentar' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        Comment::create([
            'knowledge_id' => $knowledge->id,
            'user_id'      => auth()->id(),
            'parent_id'    => $request->parent_id,
            'komentar'     => $request->komentar,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim');
    }

}
