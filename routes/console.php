<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:moonshine', function () {
    $this->info('Moonshine Technology website CMS');
})->purpose('Display Moonshine website application information');
