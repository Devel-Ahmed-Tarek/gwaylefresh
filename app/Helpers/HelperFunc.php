<?php
namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class HelperFunc
{
    /**
     * Upload file to specified path
     */
    public static function uploadFile(string $path, UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $name      = time() . rand(100, 999) . '.' . $extension;

        return (string) $file->move('uploads/' . $path, $name);
    }

    /**
     * Delete file if exists
     */
    public static function deleteFile(string $file): bool
    {
        if (file_exists($file) && is_file($file)) {
            return unlink($file);
        }

        return false;
    }

    /**
     * Get limit with default value
     */
    public static function limit(int $limit = 10): int
    {
        return $limit;
    }

    /**
     * Send standardized JSON response
     */
    public static function sendResponse(int $code = 200, ?string $msg = null, array $data = []): JsonResponse
    {
        $response = [
            'status' => $code,
            'msg'    => $msg,
            'data'   => $data,
        ];

        return response()->json($response, $code);
    }

    /**
     * Format pagination response
     */
    public static function pagination(LengthAwarePaginator $items, $resource = null): JsonResponse
    {
        if (count($items) > 0) {
            $data = [
                'rows'            => $resource ?: $items->items(),
                'paginationLinks' => [
                    'currentPages' => $items->currentPage(),
                    'perPage'      => $items->perPage(),
                    'total'        => $items->total(),
                    'lastPage'     => $items->lastPage(),
                    'hasMorePages' => $items->hasMorePages(),
                    'links'        => [
                        'first' => $items->url(1),
                        'last'  => $items->url($items->lastPage()),
                        'next'  => $items->nextPageUrl(),
                        'prev'  => $items->previousPageUrl(),
                    ],
                ],
            ];

            return self::sendResponse(200, 'تم بنجاح', $data);
        }

        return self::sendResponse(200, 'لايوجد بيانات', []);
    }

    /**
     * Send success response
     */
    public static function success(string $msg = 'تم بنجاح', array $data = []): JsonResponse
    {
        return self::sendResponse(200, $msg, $data);
    }

    /**
     * Send error response
     */
    public static function error(string $msg = 'حدث خطأ', int $code = 400, array $data = []): JsonResponse
    {
        return self::sendResponse($code, $msg, $data);
    }

    /**
     * Send not found response
     */
    public static function notFound(string $msg = 'غير موجود'): JsonResponse
    {
        return self::sendResponse(404, $msg, []);
    }

    /**
     * Send validation error response
     */
    public static function validationError(array $errors, string $msg = 'خطأ في البيانات'): JsonResponse
    {
        return self::sendResponse(422, $msg, ['errors' => $errors]);
    }

    /**
     * Send unauthorized response
     */
    public static function unauthorized(string $msg = 'غير مصرح'): JsonResponse
    {
        return self::sendResponse(401, $msg, []);
    }

    /**
     * Send forbidden response
     */
    public static function forbidden(string $msg = 'ممنوع'): JsonResponse
    {
        return self::sendResponse(403, $msg, []);
    }

    /**
     * Send server error response
     */
    public static function serverError(string $msg = 'خطأ في الخادم'): JsonResponse
    {
        return self::sendResponse(500, $msg, []);
    }
}