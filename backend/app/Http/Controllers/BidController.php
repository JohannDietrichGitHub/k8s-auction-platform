<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Bid;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BidController extends Controller
{
    public function index(string $articleId): JsonResponse
    {
        $article = Article::find($articleId);

        if (!$article) {
            return response()->json(['error' => 'Article introuvable'], 404);
        }

        $bids = Bid::where('article_id', $articleId)
            ->orderBy('amount', 'desc')
            ->get();

        return response()->json([
            'service' => 'Auction Service',
            'pod' => gethostname(),
            'data' => $bids,
        ]);
    }

    public function store(Request $request, string $articleId): JsonResponse
    {
        $article = Article::find($articleId);

        if (!$article) {
            return response()->json(['error' => 'Article introuvable'], 404);
        }

        if ($article->status !== 'active') {
            return response()->json(['error' => 'Cette enchère est terminée'], 422);
        }

        if ($article->ends_at && $article->ends_at->isPast()) {
            $article->update(['status' => 'ended']);
            return response()->json(['error' => 'Cette enchère est expirée'], 422);
        }

        $validated = $request->validate([
            'bidder_name' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validated['amount'] <= $article->current_price) {
            return response()->json([
                'error' => 'Le montant doit être supérieur au prix actuel (' . $article->current_price . '€)',
            ], 422);
        }

        $bid = Bid::create([
            'article_id' => $articleId,
            'bidder_name' => $validated['bidder_name'],
            'amount' => $validated['amount'],
        ]);

        $article->update([
            'current_price' => $validated['amount'],
            'bids_count' => ($article->bids_count ?? 0) + 1,
        ]);

        return response()->json([
            'message' => 'Enchère placée avec succès',
            'data' => [
                'bid' => $bid,
                'article' => $article->fresh(),
            ],
        ], 201);
    }
}
