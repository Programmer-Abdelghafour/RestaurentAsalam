<?php

namespace App\Services;

use App\Models\Dish;
use Illuminate\Http\UploadedFile;

class DishImageUploader
{
    public function store(UploadedFile $file, ?Dish $replacing = null): string
    {
        $path = $file->store('dishes', 'public');

        $replacing?->deleteStoredImage();

        return $path;
    }
}
