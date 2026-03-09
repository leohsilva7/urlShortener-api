<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Url;
use App\Services\ShortenerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function __construct(private readonly ShortenerService $shortenerService) {}

    public function generateShortUrl(Request $request): JsonResponse
    {
        $validate = $request->validate([
            'url' => 'required|string|min:7',
        ]);
        $url = $request->user()->urls()->create([
            'original_url' => $validate['url'],
        ]);
        $shortHash = $this->shortenerService->encode($url->id);
        $shortUrl = \url('/api/'.$shortHash);
        $url->update([
            'short_url' => $shortHash,
        ]);

        return response()->json([
            'message' => 'Url Salva!',
            'data' => [
                'id' => $url->id,
                'short_url' => $shortUrl,
            ],
        ], 201);
    }

    public function redirect(string $encoded): RedirectResponse
    {
        try {
            $id = $this->shortenerService->decode($encoded);
        } catch (\InvalidArgumentException) {
            abort(404);
        }
        $url = Url::findOrFail($id);

        return redirect()->away($url->original_url, 302);
    }
}
