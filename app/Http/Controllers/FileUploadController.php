<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class FileUploadController extends Controller
{
    public function __construct()
    {
        // Cấu hình Cloudinary
        Configuration::instance([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET')
            ],
            'url' => [
                'secure' => true
            ]
        ]);
    }

    public function showUploadForm()
    {
        return view('upload');
    }

    public function storeUploads(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $uploadApi = new UploadApi();
            
            $result = $uploadApi->upload(
                $request->file('file')->getRealPath(),
                [
                    'folder' => 'shop',
                    'resource_type' => 'auto'
                ]
            );

            return back()->with([
                'success' => 'Upload thành công!',
                'url' => $result['secure_url'],
                'public_id' => $result['public_id']
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi upload: ' . $e->getMessage());
        }
    }

    // Xóa ảnh (bonus)
    public function deleteImage($publicId)
    {
        try {
            $uploadApi = new UploadApi();
            $result = $uploadApi->destroy($publicId);
            
            return response()->json(['success' => true, 'result' => $result]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}