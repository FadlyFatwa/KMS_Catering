<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Knowledge;
use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    
    public function index(Request $request)
    {
        $search = $request->search;

        $data = Knowledge::with('category')
            ->when($search, function ($query) use ($search) {

                // Pecah keyword per kata
                $keywords = preg_split('/\s+/', trim($search));

                foreach ($keywords as $word) {
                    $query->where(function ($q) use ($word) {
                        $q->where('judul', 'like', "%{$word}%")
                        ->orWhere('konten', 'like', "%{$word}%");
                    });
                }

            })
            ->latest()
            ->get();

        return view('knowledge.index', compact('data', 'search'));
    }




   public function show(Knowledge $knowledge)
    {
        $knowledge->load([
            'category',
            'user',
            'comments' => function ($query) {
                $query->whereNull('parent_id') // komentar utama
                    ->with([
                        'user',
                        'replies.user'
                    ])
                    ->latest();
            }
        ]);

        return view('knowledge.show', compact('knowledge'));
    }


    public function create() {
        $categories = Category::all();
        return view('knowledge.create', compact('categories'));
    }

    public function store(Request $request) {
        Knowledge::create([
            'judul' => $request->judul,
            'konten' => $request->konten,
            'type' => $request->type,
            'category_id' => $request->category_id,
            'user_id' => auth()->id()
        ]);
        return redirect()->route('knowledge.index');
    }

    public function edit(Knowledge $knowledge)
    {
        $categories = Category::all();
        return view('knowledge.edit', compact('knowledge','categories'));
    }

    public function update(Request $request, Knowledge $knowledge)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:explicit,tacit',
            'konten' => 'required|string',
        ]);

        $knowledge->update([
            'judul' => $request->judul,
            'category_id' => $request->category_id,
            'type' => $request->type,
            'konten' => $request->konten,
        ]);

        return redirect()
            ->route('knowledge.index')
            ->with('success', 'Knowledge berhasil diperbarui.');
    }


}
