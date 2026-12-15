<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = MenuItem::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'items' => MenuItemResource::collection($items),
        ]);
    }

    public function store(MenuItemRequest $request): JsonResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu-items', 'public');
            $data['image_url'] = '/storage/' . $path;
        }

        $data['is_available'] = $data['is_available'] ?? true;

        $item = MenuItem::create($data);

        return response()->json([
            'message' => 'Menu item created successfully.',
            'item' => new MenuItemResource($item),
        ], 201);
    }

    public function show(MenuItem $menuItem): JsonResponse
    {
        return response()->json([
            'item' => new MenuItemResource($menuItem),
        ]);
    }

    public function update(MenuItemRequest $request, MenuItem $menuItem): JsonResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $this->deleteLocalImage($menuItem->image_url);
            $path = $request->file('image')->store('menu-items', 'public');
            $data['image_url'] = '/storage/' . $path;
        } elseif (!array_key_exists('image_url', $data) || $data['image_url'] === null) {
            unset($data['image_url']);
        }

        $menuItem->update($data);

        return response()->json([
            'message' => 'Menu item updated successfully.',
            'item' => new MenuItemResource($menuItem->fresh()),
        ]);
    }

    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $this->deleteLocalImage($menuItem->image_url);
        $menuItem->delete();

        return response()->json([
            'message' => 'Menu item deleted successfully.',
        ]);
    }

    private function deleteLocalImage(?string $imageUrl): void
    {
        if ($imageUrl && Str::startsWith($imageUrl, '/storage/')) {
            $relative = Str::after($imageUrl, '/storage/');
            Storage::disk('public')->delete($relative);
        }
    }
}
