<?php
namespace App\Services;

use App\Helpers\HelperFunc;
use Illuminate\Http\UploadedFile;

class FileService
{
    /**
     * Upload file to specified path
     */
    public function uploadFile(string $path, UploadedFile $file): string
    {
        return HelperFunc::uploadFile($path, $file);
    }

    /**
     * Upload multiple files
     */
    public function uploadMultipleFiles(string $path, array $files): array
    {
        $uploadedFiles = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $uploadedFiles[] = $this->uploadFile($path, $file);
            }
        }

        return $uploadedFiles;
    }

    /**
     * Delete file
     */
    public function deleteFile(string $file): bool
    {
        return HelperFunc::deleteFile($file);
    }

    /**
     * Delete multiple files
     */
    public function deleteMultipleFiles(array $files): array
    {
        $results = [];

        foreach ($files as $file) {
            $results[] = $this->deleteFile($file);
        }

        return $results;
    }

    /**
     * Upload product image
     */
    public function uploadProductImage(UploadedFile $file): string
    {
        return $this->uploadFile('products', $file);
    }

    /**
     * Upload product gallery
     */
    public function uploadProductGallery(array $files): array
    {
        return $this->uploadMultipleFiles('products/gallery', $files);
    }

    /**
     * Upload box image
     */
    public function uploadBoxImage(UploadedFile $file): string
    {
        return $this->uploadFile('boxes', $file);
    }

    /**
     * Upload box gallery
     */
    public function uploadBoxGallery(array $files): array
    {
        return $this->uploadMultipleFiles('boxes/gallery', $files);
    }

    /**
     * Upload category image
     */
    public function uploadCategoryImage(UploadedFile $file): string
    {
        return $this->uploadFile('categories', $file);
    }

    /**
     * Get file URL
     */
    public function getFileUrl(string $filePath): string
    {
        return asset($filePath);
    }

    /**
     * Check if file exists
     */
    public function fileExists(string $filePath): bool
    {
        return file_exists($filePath) && is_file($filePath);
    }

    /**
     * Get file size
     */
    public function getFileSize(string $filePath): int
    {
        if ($this->fileExists($filePath)) {
            return filesize($filePath);
        }

        return 0;
    }

    /**
     * Get file extension
     */
    public function getFileExtension(string $filePath): string
    {
        return strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    }

    /**
     * Validate image file
     */
    public function validateImage(UploadedFile $file): bool
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension         = $this->getFileExtension($file->getClientOriginalName());

        return in_array($extension, $allowedExtensions) && $file->isValid();
    }

    /**
     * Validate file size
     */
    public function validateFileSize(UploadedFile $file, int $maxSizeInMB = 5): bool
    {
        $maxSizeInBytes = $maxSizeInMB * 1024 * 1024;

        return $file->getSize() <= $maxSizeInBytes;
    }
}