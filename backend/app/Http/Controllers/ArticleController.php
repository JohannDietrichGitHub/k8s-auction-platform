<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Article::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'service' => 'Auction Service',
            'pod' => gethostname(),
            'data' => $articles,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $article = Article::find($id);

        if (!$article) {
            return response()->json(['error' => 'Article introuvable'], 404);
        }

        return response()->json([
            'service' => 'Auction Service',
            'pod' => gethostname(),
            'data' => $article,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|in:electronique,mode,maison,sport,art,vehicules,livres,jeux,musique,autre',
            'condition' => 'required|string|in:neuf,comme_neuf,bon,correct,pour_pieces',
            'starting_price' => 'required|numeric|min:1',
            'seller_name' => 'required|string|max:100',
            'ends_at' => 'required|date|after:now',
        ]);

        $article = Article::create([
            ...$validated,
            'current_price' => $validated['starting_price'],
            'status' => 'active',
            'bids_count' => 0,
        ]);

        return response()->json([
            'message' => 'Article mis en enchère avec succès',
            'data' => $article,
        ], 201);
    }
}
