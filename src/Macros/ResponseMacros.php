<?php

namespace Caydeesoft\Datatables\Macros;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\ResponseFactory;

class ResponseMacros
{
    /**
     * Register the DataTables response macro.
     *
     * response()->datatable($total, $filtered, $rows);
     *     {"draw": <request draw>, "recordsTotal": ..., "recordsFiltered": ..., "data": [...]}
     */
    public static function register(): void
    {
        ResponseFactory::macro('datatable', function (int $total, int $filtered, iterable $rows): JsonResponse {
            /** @var ResponseFactory $this */
            return $this->json([
                'draw' => (int) request()->input('draw'),
                'recordsTotal' => $total,
                'recordsFiltered' => $filtered,
                'data' => is_array($rows) ? array_values($rows) : collect($rows)->values(),
            ]);
        });
    }
}
