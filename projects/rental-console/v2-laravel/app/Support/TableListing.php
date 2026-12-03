<?php
// Validates safe sort columns and page sizes for the list screens.
namespace App\Support;

use Illuminate\Http\Request;

class TableListing
{
    public static function resolve(Request $request, array $columns, string $defaultSort, int $defaultPerPage = 25): array
    {
        $sort = (string) $request->query('sort', $defaultSort);
        if (!array_key_exists($sort, $columns)) {
            $sort = $defaultSort;
        }

        $direction = strtolower((string) $request->query('direction', 'asc'));
        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $allowedPageSizes = [25, 50, 100, 200];
        $perPage = (int) $request->query('per_page', $defaultPerPage);
        if (!in_array($perPage, $allowedPageSizes, true)) {
            $perPage = $defaultPerPage;
        }

        return [
            'sort' => $sort,
            'column' => $columns[$sort],
            'direction' => $direction,
            'perPage' => $perPage,
        ];
    }
}
