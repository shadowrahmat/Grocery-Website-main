<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class MediaController extends Controller
{
    public function index(): Response
    {
        $this->ensureDirectory();

        $files = Storage::disk('public')->files('media');

        $media = collect($files)
            ->map(fn($file) => [
                'name'          => basename($file),
                'url'           => asset('storage/' . $file),
                'size'          => Storage::disk('public')->size($file),
                'extension'     => strtolower(pathinfo($file, PATHINFO_EXTENSION)),
                'last_modified' => Storage::disk('public')->lastModified($file),
            ])
            ->sortByDesc('last_modified')
            ->values();

        return Inertia::render('Admin/Media/Index', ['media' => $media]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120|mimes:jpg,jpeg,png,gif,webp,svg,avif,bmp,pdf',
        ]);

        $this->ensureDirectory();

        $request->file('file')->store('media', 'public');

        return back();
    }

    public function destroy(string $filename)
    {
        $path = 'media/' . basename($filename);

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        return back();
    }

    private function ensureDirectory(): void
    {
        if (! Storage::disk('public')->exists('media')) {
            Storage::disk('public')->makeDirectory('media');
        }
    }
}
