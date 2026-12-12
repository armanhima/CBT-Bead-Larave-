<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataTableService
{
    /**
     * Build a DataTables server-side JSON response compatible with jQuery DataTables.
     *
     * @param  array<string, string>  $columnMap  Maps returned/requested column alias => qualified DB expression
     * @param  array<string, callable(object): mixed>  $computedColumns  Additional or overridden columns
     * @param  array<int, string>  $searchColumns  Qualified DB columns searched by global search
     */
    public function make(
        Request $request,
        Builder $baseQuery,
        array $columnMap = [],
        array $computedColumns = [],
        array $searchColumns = [],
        bool $hasGroupBy = false,
    ): JsonResponse {
        $draw = (int) $request->input('draw', 0);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);

        $recordsTotal = $this->countQuery($baseQuery, $hasGroupBy);

        $filteredQuery = clone $baseQuery;
        $searchValue = trim((string) data_get($request->input('search', []), 'value', ''));

        if ($searchValue !== '') {
            $searchable = $this->resolveSearchableColumns($request, $columnMap, $searchColumns);
            if ($searchable !== []) {
                $filteredQuery->where(function (Builder $q) use ($searchable, $searchValue) {
                    $first = true;
                    foreach ($searchable as $col) {
                        $method = $first ? 'where' : 'orWhere';
                        $q->{$method}($col, 'like', '%' . $searchValue . '%');
                        $first = false;
                    }
                });
            }
        }

        $recordsFiltered = $searchValue === ''
            ? $recordsTotal
            : $this->countQuery($filteredQuery, $hasGroupBy);

        // Apply ordering
        $orders = $request->input('order', []);
        $columns = $request->input('columns', []);

        if (is_array($orders) && $orders !== []) {
            foreach ($orders as $order) {
                $colIdx = (int) ($order['column'] ?? 0);
                $dir = strtolower((string) ($order['dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';
                $colData = $columns[$colIdx]['data'] ?? null;

                // Hanya kolom yang terdaftar di $columnMap; nama kolom dari request tidak pernah
                // masuk ke SQL mentah (mencegah SQL injection lewat columns[i][data]).
                if (is_string($colData) && isset($columnMap[$colData])) {
                    $filteredQuery->orderByRaw("{$columnMap[$colData]} {$dir}");
                }
            }
        }

        if ($length > 0) {
            $filteredQuery->offset($start)->limit($length);
        }

        $rows = $filteredQuery->get()->map(function ($row) use ($computedColumns) {
            $arr = (array) $row;
            foreach ($computedColumns as $key => $callback) {
                $arr[$key] = $callback($row);
            }

            return $arr;
        })->values();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $rows,
        ]);
    }

    private function countQuery(Builder $query, bool $hasGroupBy): int
    {
        if (! $hasGroupBy) {
            return (clone $query)->count();
        }

        $sub = clone $query;

        // fromSub membawa binding subquery tepat satu kali (sebelumnya binding terpasang dua kali
        // sehingga query ber-GROUP BY dengan filter gagal "Invalid parameter number").
        return (int) $sub->getConnection()->query()
            ->fromSub($sub, 'dt_count_table')
            ->count();
    }

    /**
     * @param  array<string, string>  $columnMap
     * @param  array<int, string>  $searchColumns
     * @return array<int, string>
     */
    private function resolveSearchableColumns(Request $request, array $columnMap, array $searchColumns): array
    {
        if ($searchColumns !== []) {
            return $searchColumns;
        }

        $columns = $request->input('columns', []);
        $result = [];

        if (! is_array($columns)) {
            return [];
        }

        foreach ($columns as $col) {
            $isSearchable = ($col['searchable'] ?? 'false');
            if ($isSearchable !== true && $isSearchable !== 'true' && $isSearchable !== '1') {
                continue;
            }
            $dataName = $col['data'] ?? null;
            if (is_string($dataName) && $dataName !== '' && isset($columnMap[$dataName])) {
                $result[] = $columnMap[$dataName];
            }
        }

        return array_values(array_unique($result));
    }
}
