<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\DiffService;
use Illuminate\Http\Request;

class CorrectionController extends Controller
{
    public function store(Request $request, Post $post, DiffService $diffService)
    {
        $validated = $request->validate([
            'corrected_content' => 'required|string|min:5',
            'general_comment' => 'nullable|string|max:1000',
        ]);

        if ($post->user_id === $request->user()->id) {
            abort(403, 'No puedes corregir tu propio texto.');
        }

        $diffHtml = $diffService->generateHtmlDiff(
            $post->content,
            $validated['corrected_content']
        );

        $post->corrections()->create([
            'user_id' => $request->user()->id,
            'corrected_content' => $validated['corrected_content'],
            'diff_html' => $diffHtml,
            'general_comment' => $validated['general_comment'],
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', '¡Corrección publicada!');
    }
}