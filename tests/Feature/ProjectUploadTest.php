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
