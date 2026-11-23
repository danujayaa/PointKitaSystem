<?php

use App\Models\Help\HelpArticle;
use App\Models\Help\HelpVideo;
use App\Services\Superadmin\Help\HelpGuideService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

it('storeArticle membuat slug unik', function () {
    HelpArticle::factory()->create(['slug' => 'cara-reset-password']);

    $article = app(HelpGuideService::class)->storeArticle([
        'title'   => 'Cara Reset Password',
        'content' => 'Isi artikel',
    ]);

    expect($article->slug)->toBe('cara-reset-password-1');
});

it('updateArticle mempertahankan slug unik kecuali dirinya sendiri', function () {
    $article = HelpArticle::factory()->create(['title' => 'Lama', 'slug' => 'lama']);

    $updated = app(HelpGuideService::class)->updateArticle($article, [
        'title'   => 'Lama',      // judul sama → slug tetap
        'content' => 'Baru',
    ]);

    expect($updated->slug)->toBe('lama');
});

it('storeVideo menyimpan thumbnail', function () {
    $file = UploadedFile::fake()->image('thumb.jpg');

    $video = app(HelpGuideService::class)->storeVideo([
        'title'     => 'Video 1',
        'video_url' => 'https://youtube.com/x',
    ], $file);

    expect($video->thumbnail)->not->toBeNull();
    Storage::disk('public')->assertExists($video->thumbnail);
});

it('updateVideo menghapus thumbnail lama kalau diganti', function () {
    $old = UploadedFile::fake()->image('old.jpg');
    $video = app(HelpGuideService::class)->storeVideo([
        'title' => 'Video', 'video_url' => 'https://x',
    ], $old);

    $oldPath = $video->thumbnail;

    $new = UploadedFile::fake()->image('new.jpg');
    app(HelpGuideService::class)->updateVideo($video, [
        'title' => 'Video', 'video_url' => 'https://x',
    ], $new);

    Storage::disk('public')->assertMissing($oldPath);
});

it('toggle mengubah is_active', function () {
    $article = HelpArticle::factory()->create(['is_active' => true]);

    app(HelpGuideService::class)->toggle('article', $article->id);

    expect($article->fresh()->is_active)->toBeFalse();
});
