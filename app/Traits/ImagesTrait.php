<?php

namespace App\Traits;


trait ImagesTrait
{

    protected function saveImage($photo, $folderimage)
    {
        $imageName = time() . '.' . $photo->extension();
        $path = $folderimage;
        $photo->move($path, $imageName);

        return $imageName;
    }

}
