<?php

namespace App\Helpers;

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class CloudinaryHelper
{
    /**
     * Upload file lên Cloudinary
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @return array
     */
    public static function upload($file, $folder = 'shop')
    {
        // Khởi tạo Cloudinary Configuration (chỉ cần gọi 1 lần)
        Configuration::instance([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => true
            ]
        ]);

        $uploadApi = new UploadApi();

        return $uploadApi->upload($file->getRealPath(), [
            'folder' => $folder,
            'resource_type' => 'auto'
        ]);
    }
}
