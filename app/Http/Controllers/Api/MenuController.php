<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MenuItem::query()->orderBy('category')->orderBy('name');

        if ($request->filled('category') && $request->string('category')->toString() !== 'All') {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->has('is_veg') && $request->input('is_veg') !== '') {
            $query->where('is_veg', filter_var($request->input('is_veg'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $items = $query->get();
        $categories = MenuItem::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        $tableValid = null;
        if ($request->filled('table')) {
            $tableNumber = (int) $request->input('table');
            $tableValid = RestaurantTable::where('table_number', $tableNumber)
                ->where('is_active', true)
                ->exists();
        }

        return response()->json([
            'items' => MenuItemResource::collection($items),
            'categories' => $categories,
            'table_valid' => $tableValid,
        ]);
    }
}
