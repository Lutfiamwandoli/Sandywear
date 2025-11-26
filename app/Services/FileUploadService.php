<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class FileUploadService
{
    /**
     * Upload and process an image file
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return string|null
     */
    public function uploadImage(UploadedFile $file, string $directory = 'uploads', array $options = []): ?string
    {
        try {
            // Validate file
            if (!$this->isValidImage($file)) {
                throw new \Exception('Invalid image file');
            }

            // Generate unique filename
            $filename = $this->generateUniqueFilename($file);
            $path = $directory . '/' . $filename;

            // Default options
            $defaultOptions = [
                'resize' => true,
                'width' => 800,
                'height' => 600,
                'quality' => 85,
                'maintain_aspect_ratio' => true,
                'create_thumbnail' => false,
                'thumbnail_width' => 200,
                'thumbnail_height' => 200,
            ];

            $options = array_merge($defaultOptions, $options);

            // Process and save image
            if ($options['resize']) {
                $this->processAndSaveImage($file, $path, $options);
            } else {
                // Save original file without processing
                Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
            }

            // Create thumbnail if requested
            if ($options['create_thumbnail']) {
                $this->createThumbnail($file, $directory, $filename, $options);
            }

            return $path;

        } catch (\Exception $e) {
            \Log::error('File upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload multiple images
     *
     * @param array $files
     * @param string $directory
     * @param array $options
     * @return array
     */
    public function uploadMultipleImages(array $files, string $directory = 'uploads', array $options = []): array
    {
        $uploadedPaths = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $path = $this->uploadImage($file, $directory, $options);
                if ($path) {
                    $uploadedPaths[] = $path;
                }
            }
        }

        return $uploadedPaths;
    }

    /**
     * Delete an uploaded file
     *
     * @param string $path
     * @return bool
     */
    public function deleteFile(string $path): bool
    {
        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                
                // Also delete thumbnail if exists
                $thumbnailPath = $this->getThumbnailPath($path);
                if (Storage::disk('public')->exists($thumbnailPath)) {
                    Storage::disk('public')->delete($thumbnailPath);
                }
                
                return true;
            }
            return false;
        } catch (\Exception $e) {
            \Log::error('File deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validate if file is a valid image
     *
     * @param UploadedFile $file
     * @return bool
     */
    private function isValidImage(UploadedFile $file): bool
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        return in_array($file->getMimeType(), $allowedMimes) && 
               in_array(strtolower($file->getClientOriginalExtension()), $allowedExtensions) &&
               $file->getSize() <= 5 * 1024 * 1024; // 5MB max
    }

    /**
     * Generate unique filename
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('YmdHis');
        $random = Str::random(8);
        
        return $timestamp . '_' . $random . '.' . $extension;
    }

    /**
     * Process and save image with resizing
     *
     * @param UploadedFile $file
     * @param string $path
     * @param array $options
     * @return void
     */
    private function processAndSaveImage(UploadedFile $file, string $path, array $options): void
    {
        // For now, we'll use basic file operations since Intervention Image might not be installed
        // In a real application, you would install and use Intervention Image for better image processing
        
        $image = imagecreatefromstring(file_get_contents($file->getRealPath()));
        
        if ($image !== false) {
            $originalWidth = imagesx($image);
            $originalHeight = imagesy($image);
            
            if ($options['maintain_aspect_ratio']) {
                $ratio = min($options['width'] / $originalWidth, $options['height'] / $originalHeight);
                $newWidth = (int)($originalWidth * $ratio);
                $newHeight = (int)($originalHeight * $ratio);
            } else {
                $newWidth = $options['width'];
                $newHeight = $options['height'];
            }
            
            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG and GIF
            if ($file->getMimeType() === 'image/png' || $file->getMimeType() === 'image/gif') {
                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
                $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                imagefilledrectangle($resizedImage, 0, 0, $newWidth, $newHeight, $transparent);
            }
            
            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
            
            // Save based on file type
            $fullPath = storage_path('app/public/' . $path);
            $directory = dirname($fullPath);
            
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            
            switch ($file->getMimeType()) {
                case 'image/jpeg':
                case 'image/jpg':
                    imagejpeg($resizedImage, $fullPath, $options['quality']);
                    break;
                case 'image/png':
                    imagepng($resizedImage, $fullPath, (int)(9 - ($options['quality'] / 10)));
                    break;
                case 'image/gif':
                    imagegif($resizedImage, $fullPath);
                    break;
                case 'image/webp':
                    if (function_exists('imagewebp')) {
                        imagewebp($resizedImage, $fullPath, $options['quality']);
                    } else {
                        // Fallback to JPEG if WebP is not supported
                        imagejpeg($resizedImage, $fullPath, $options['quality']);
                    }
                    break;
            }
            
            imagedestroy($image);
            imagedestroy($resizedImage);
        } else {
            // Fallback: save original file
            Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
        }
    }

    /**
     * Create thumbnail
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $filename
     * @param array $options
     * @return void
     */
    private function createThumbnail(UploadedFile $file, string $directory, string $filename, array $options): void
    {
        $thumbnailPath = $directory . '/thumbnails/' . $filename;
        
        $thumbnailOptions = array_merge($options, [
            'width' => $options['thumbnail_width'],
            'height' => $options['thumbnail_height'],
            'maintain_aspect_ratio' => true,
        ]);
        
        $this->processAndSaveImage($file, $thumbnailPath, $thumbnailOptions);
    }

    /**
     * Get thumbnail path
     *
     * @param string $originalPath
     * @return string
     */
    private function getThumbnailPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/thumbnails/' . $pathInfo['basename'];
    }

    /**
     * Get file URL
     *
     * @param string $path
     * @return string
     */
    public function getFileUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Get thumbnail URL
     *
     * @param string $originalPath
     * @return string|null
     */
    public function getThumbnailUrl(string $originalPath): ?string
    {
        $thumbnailPath = $this->getThumbnailPath($originalPath);
        
        if (Storage::disk('public')->exists($thumbnailPath)) {
            return Storage::disk('public')->url($thumbnailPath);
        }
        
        return null;
    }
}
