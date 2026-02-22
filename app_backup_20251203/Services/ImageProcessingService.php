<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Image Processing Service
 * 
 * Handles image upload, compression, thumbnail generation, and optimization.
 */
class ImageProcessingService
{
    protected $maxWidth = 1920;
    protected $maxHeight = 1080;
    protected $maxFileSize = 500000; // 500KB in bytes
    protected $quality = 85;
    
    /**
     * Process and upload single image.
     * 
     * @param UploadedFile $file
     * @return array ['path' => string, 'thumbnail' => string, 'size' => int]
     */
    public function processImage(UploadedFile $file): array
    {
        // Validate file
        $this->validateImage($file);
        
        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $directory = 'uploads/customers/' . date('Y/m');
        
        // Create directory if not exists
        Storage::disk('public')->makeDirectory($directory);
        
        // Store image (basic upload - compression can be added with Intervention Image)
        $path = $file->storeAs($directory, $filename, 'public');
        
        // Generate thumbnail path (thumbnail generation requires Intervention Image)
        $thumbnailPath = $directory . '/thumb_' . $filename;
        
        // TODO: Install intervention/image package for advanced processing:
        // composer require intervention/image
        // Then uncomment the advanced processing code above
        
        return [
            'path' => $path,
            'thumbnail' => $thumbnailPath,
            'size' => Storage::disk('public')->size($path),
            'original_name' => $file->getClientOriginalName(),
        ];
    }
    
    /**
     * Process multiple images.
     * 
     * @param array $files Array of UploadedFile
     * @return array Array of processed image data
     */
    public function processMultipleImages(array $files): array
    {
        $processed = [];
        $failed = [];
        
        foreach ($files as $file) {
            try {
                $processed[] = $this->processImage($file);
            } catch (\Exception $e) {
                $failed[] = [
                    'name' => $file->getClientOriginalName(),
                    'error' => $e->getMessage(),
                ];
            }
        }
        
        return [
            'success' => $processed,
            'failed' => $failed,
        ];
    }
    
    /**
     * Generate thumbnail (requires Intervention Image).
     * 
     * @param mixed $image
     * @param string $directory
     * @param string $filename
     * @return string Thumbnail path
     */
    protected function generateThumbnail($image, string $directory, string $filename): string
    {
        // Placeholder - requires Intervention Image
        return $directory . '/thumb_' . $filename;
    }
    
    /**
     * Compress image to target size (requires Intervention Image).
     * 
     * @param mixed $image
     * @param string $path
     * @return void
     */
    protected function compressToTargetSize($image, string $path): void
    {
        // Placeholder - requires Intervention Image
        // For now, images are stored as-is
    }
    
    /**
     * Validate image file.
     * 
     * @param UploadedFile $file
     * @return void
     * @throws \Exception
     */
    protected function validateImage(UploadedFile $file): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5242880; // 5MB
        
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Invalid image type. Allowed: JPG, PNG, GIF, WEBP');
        }
        
        if ($file->getSize() > $maxSize) {
            throw new \Exception('Image size exceeds 5MB limit');
        }
    }
    
    /**
     * Delete image and thumbnail.
     * 
     * @param string $path
     * @return bool
     */
    public function deleteImage(string $path): bool
    {
        $deleted = false;
        
        if (Storage::disk('public')->exists($path)) {
            $deleted = Storage::disk('public')->delete($path);
        }
        
        // Delete thumbnail
        $thumbnailPath = dirname($path) . '/thumb_' . basename($path);
        if (Storage::disk('public')->exists($thumbnailPath)) {
            Storage::disk('public')->delete($thumbnailPath);
        }
        
        return $deleted;
    }
}

