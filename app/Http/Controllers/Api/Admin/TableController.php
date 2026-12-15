<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(): JsonResponse
    {
        $tables = RestaurantTable::orderBy('table_number')->get();

        return response()->json([
            'tables' => $tables,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'count' => ['nullable', 'integer', 'min:1', 'max:200'],
            'table_number' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        if (!empty($validated['count'])) {
            $targetCount = (int) $validated['count'];
            for ($i = 1; $i <= $targetCount; $i++) {
                RestaurantTable::firstOrCreate(
                    ['table_number' => $i],
                    ['is_active' => true]
                );
            }
        } elseif (!empty($validated['table_number'])) {
            RestaurantTable::updateOrCreate(
                ['table_number' => (int) $validated['table_number']],
                ['is_active' => true]
            );
        } else {
            return response()->json([
                'message' => 'Please provide either a table count or a table number.',
            ], 422);
        }

        $tables = RestaurantTable::orderBy('table_number')->get();

        return response()->json([
            'message' => 'Tables updated successfully.',
            'tables' => $tables,
        ], 201);
    }

    public function update(Request $request, RestaurantTable $table): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $table->update(['is_active' => $validated['is_active']]);

        return response()->json([
            'message' => "Table {$table->table_number} updated.",
            'table' => $table,
        ]);
    }

    public function destroy(RestaurantTable $table): JsonResponse
    {
        $table->delete();

        return response()->json([
            'message' => 'Table removed.',
        ]);
    }
}
