<?php

namespace App\Services\Superadmin\Help;

use App\Models\Help\HelpArticle;
use App\Models\Help\HelpVideo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HelpGuideService
{
    public function getArticles()
    {
        return HelpArticle::orderByDesc('created_at')
            ->paginate(10, ['*'], 'articles_page')
            ->withQueryString();
    }

    public function getVideos()
    {
        return HelpVideo::orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'videos_page')
            ->withQueryString();
    }

    private function uniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $counter = 1;

        while (
            HelpArticle::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function storeArticle(array $data): HelpArticle
    {
        return DB::transaction(function () use ($data) {
            return HelpArticle::create([
                'title' => $data['title'],
                'slug' => $this->uniqueSlug($data['title']),
                'content' => $data['content'],
            ]);
        });
    }

    public function updateArticle(
        HelpArticle $article,
        array $data
    ): HelpArticle {
        $article->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $article->id),
            'content' => $data['content'],
        ]);

        return $article->refresh();
    }

    public function storeVideo(
        array $data,
        ?UploadedFile $thumbnail = null
    ): HelpVideo {
        $path = $thumbnail?->store('help/videos', 'public');

        try {
            return HelpVideo::create([
                'title' => $data['title'],
                'category' => $data['category'] ?? null,
                'thumbnail' => $path,
                'video_url' => $data['video_url'],
                'duration' => $data['duration'] ?? 0,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }
    }

    public function updateVideo(
        HelpVideo $video,
        array $data,
        ?UploadedFile $thumbnail = null
    ): HelpVideo {
        $oldThumbnail = $video->thumbnail;
        $newPath = $thumbnail?->store('help/videos', 'public');

        try {
            $video->update([
                'title' => $data['title'],
                'category' => $data['category'] ?? null,
                'video_url' => $data['video_url'],
                'duration' => $data['duration'] ?? 0,
                'sort_order' => $data['sort_order'] ?? 0,
                'thumbnail' => $newPath ?? $oldThumbnail,
            ]);

            if ($newPath && $oldThumbnail) {
                Storage::disk('public')->delete($oldThumbnail);
            }

            return $video->refresh();
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $e;
        }
    }

    public function toggle(string $type, string $id): void
    {
        $model = $type === 'article'
            ? HelpArticle::findOrFail($id)
            : HelpVideo::findOrFail($id);

        $model->update([
            'is_active' => ! $model->is_active,
        ]);
    }
}
