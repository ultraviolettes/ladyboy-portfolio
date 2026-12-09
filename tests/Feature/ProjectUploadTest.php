<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadController;

it('accepte une vidéo de plus de 12 Mo', function () {
    Storage::fake('tmp-for-tests');

    $paths = (new FileUploadController)->validateAndStore(
        [UploadedFile::fake()->create('clip.mp4', 50 * 1024, 'video/mp4')],
        'tmp-for-tests',
    );

    expect($paths)->toHaveCount(1);
});

it('range les envois temporaires hors du dossier public', function () {
    config(['filesystems.default' => 'public']); // comme en prod

    // Même choix que FileUploadConfiguration::disk() hors tests (en test, Livewire force un faux disque)
    $disk = config('livewire.temporary_file_upload.disk') ?: config('filesystems.default');

    expect(Storage::disk($disk)->path('livewire-tmp'))->toStartWith(storage_path('app/private'));
});
