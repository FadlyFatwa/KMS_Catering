<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Knowledge;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'knowledgeCount' => Knowledge::count(),
            'categoryCount' => Category::count(),
            'userCount' => User::count(),
            'latestKnowledge' => Knowledge::with('category')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function __invoke(Request $request)
    {
        $q = trim($request->q);

        // Jika kosong / terlalu pendek
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        // Pecah kata (multi keyword)
        $keywords = preg_split('/\s+/', $q);

        $data = Knowledge::with('category')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $word) {
                    $query->where(function ($q2) use ($word) {
                        $q2->where('judul', 'like', "%{$word}%")
                           ->orWhere('konten', 'like', "%{$word}%");
                    });
                }
            })
            ->latest()
            ->limit(6)
            ->get()
            ->map(function ($item) {
                return [
                    'id'       => $item->id,
                    'judul'    => $item->judul,
                    'category' => $item->category->nama ?? '-',
                    'type'     => $item->type,
                    'excerpt'  => Str::limit(strip_tags($item->konten), 120),
                ];
            });

        return response()->json($data);
    }

}
