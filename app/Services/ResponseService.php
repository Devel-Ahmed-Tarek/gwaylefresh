<?php
namespace App\Services;

use App\Helpers\HelperFunc;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ResponseService
{
    /**
     * Send success response
     */
    public function success(string $message = 'تم بنجاح', array $data = []): JsonResponse
    {
        return HelperFunc::success($message, $data);
    }

    /**
     * Send error response
     */
    public function error(string $message = 'حدث خطأ', int $code = 400, array $data = []): JsonResponse
    {
        return HelperFunc::error($message, $code, $data);
    }

    /**
     * Send not found response
     */
    public function notFound(string $message = 'غير موجود'): JsonResponse
    {
        return HelperFunc::notFound($message);
    }

    /**
     * Send validation error response
     */
    public function validationError(array $errors, string $message = 'خطأ في البيانات'): JsonResponse
    {
        return HelperFunc::validationError($errors, $message);
    }

    /**
     * Send unauthorized response
     */
    public function unauthorized(string $message = 'غير مصرح'): JsonResponse
    {
        return HelperFunc::unauthorized($message);
    }

    /**
     * Send forbidden response
     */
    public function forbidden(string $message = 'ممنوع'): JsonResponse
    {
        return HelperFunc::forbidden($message);
    }

    /**
     * Send server error response
     */
    public function serverError(string $message = 'خطأ في الخادم'): JsonResponse
    {
        return HelperFunc::serverError($message);
    }

    /**
     * Send paginated response
     */
    public function paginated(LengthAwarePaginator $items, $resource = null, string $message = 'تم بنجاح'): JsonResponse
    {
        if (count($items) > 0) {
            $data = [
                'rows'       => $resource ?: $items->items(),
                'pagination' => [
                    'current_page'   => $items->currentPage(),
                    'per_page'       => $items->perPage(),
                    'total'          => $items->total(),
                    'last_page'      => $items->lastPage(),
                    'has_more_pages' => $items->hasMorePages(),
                    'links'          => [
                        'first' => $items->url(1),
                        'last'  => $items->url($items->lastPage()),
                        'next'  => $items->nextPageUrl(),
                        'prev'  => $items->previousPageUrl(),
                    ],
                ],
            ];

            return $this->success($message, $data);
        }

        return $this->success('لايوجد بيانات', []);
    }

    /**
     * Send collection response
     */
    public function collection($items, string $message = 'تم بنجاح'): JsonResponse
    {
        return $this->success($message, ['data' => $items]);
    }

    /**
     * Send single item response
     */
    public function item($item, string $message = 'تم بنجاح'): JsonResponse
    {
        return $this->success($message, ['data' => $item]);
    }

    /**
     * Send created response
     */
    public function created($item, string $message = 'تم الإنشاء بنجاح'): JsonResponse
    {
        return HelperFunc::sendResponse(201, $message, ['data' => $item]);
    }

    /**
     * Send updated response
     */
    public function updated($item, string $message = 'تم التحديث بنجاح'): JsonResponse
    {
        return $this->success($message, ['data' => $item]);
    }

    /**
     * Send deleted response
     */
    public function deleted(string $message = 'تم الحذف بنجاح'): JsonResponse
    {
        return $this->success($message, []);
    }
}
