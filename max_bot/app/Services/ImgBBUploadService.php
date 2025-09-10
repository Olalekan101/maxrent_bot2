<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImgBBUploadService
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.imgbb.api_key');
        $this->baseUrl = config('services.imgbb.base_url');
    }

    /**
     * Upload single image to ImgBB
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $name
     * @return array
     */
    public function uploadImage($file, $name = null)
    {
        try {
            // Convert image to base64
            $base64Image = base64_encode(file_get_contents($file->getRealPath()));
            
            // Prepare the request
            $response = Http::timeout(60)->asForm()->post($this->baseUrl, [
                'key' => $this->apiKey,
                'image' => $base64Image,
                'name' => $name ?: 'property_' . time() . '_' . uniqid(),
                'expiration' => 0 // Never expires
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['success']) && $result['success']) {
                Log::info('ImgBB upload successful', [
                    'url' => $result['data']['url'],
                    'original_name' => $file->getClientOriginalName()
                ]);

                return [
                    'success' => true,
                    'url' => $result['data']['url'],
                    'display_url' => $result['data']['display_url'],
                    'delete_url' => $result['data']['delete_url'],
                    'size' => $result['data']['size'],
                    'original_name' => $file->getClientOriginalName()
                ];
            } else {
                $errorMessage = $result['error']['message'] ?? 'Unknown upload error';
                Log::error('ImgBB upload failed', [
                    'error' => $errorMessage,
                    'response' => $result
                ]);

                return [
                    'success' => false,
                    'error' => $errorMessage
                ];
            }

        } catch (\Exception $e) {
            Log::error('ImgBB upload exception', [
                'message' => $e->getMessage(),
                'file' => $file->getClientOriginalName()
            ]);

            return [
                'success' => false,
                'error' => 'Upload failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Upload multiple images to ImgBB
     * 
     * @param array $files
     * @return array
     */
    public function uploadMultipleImages($files)
    {
        $uploadedImages = [];
        $errors = [];
        
        foreach ($files as $index => $file) {
            $result = $this->uploadImage($file, 'property_' . time() . '_img_' . ($index + 1));
            
            if ($result['success']) {
                $uploadedImages[] = [
                    'url' => $result['url'],
                    'display_url' => $result['display_url'],
                    'delete_url' => $result['delete_url'],
                    'original_name' => $result['original_name'],
                    'size' => $result['size']
                ];
            } else {
                $errors[] = [
                    'file' => $file->getClientOriginalName(),
                    'error' => $result['error']
                ];
                Log::warning('Failed to upload image', [
                    'file' => $file->getClientOriginalName(),
                    'error' => $result['error']
                ]);
            }
        }
        
        return [
            'uploaded' => $uploadedImages,
            'errors' => $errors,
            'success_count' => count($uploadedImages),
            'error_count' => count($errors)
        ];
    }

    /**
     * Delete image from ImgBB (if you have delete URL)
     * Note: ImgBB doesn't provide API to delete images, only via delete URL
     * 
     * @param string $deleteUrl
     * @return bool
     */
    public function deleteImage($deleteUrl)
    {
        try {
            $response = Http::get($deleteUrl);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to delete image from ImgBB', [
                'delete_url' => $deleteUrl,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}