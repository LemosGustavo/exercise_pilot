<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CategoryController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse {
        $categories = Category::orderBy('name', 'asc')->get();

        return response()->json([
            'success' => true,
            'data'    => $categories
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse {

        $validated = $request->validate([
            'name'        => ['required', 'string', 'unique:categories,name', 'max:100'],
            'description' => ['required', 'string', 'max:500'],
            'status'      => ['required', 'string', 'in:activa,inactiva'],
        ]);

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Categoría creada con éxito.',
            'data'    => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): JsonResponse {
        return response()->json([
            'success' => true,
            'data'    => $category
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): JsonResponse {
        $validated = $request->validate([
            'name'        => ['sometimes', 'string', Rule::unique('categories')->ignore($category->id), 'max:100'],
            'description' => ['sometimes', 'string', 'max:500'],
            'status'      => ['sometimes', 'string', 'in:activa,inactiva'],
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Categoría actualizada con éxito.',
            'data'    => $category
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): JsonResponse {
        if ($category->articles()->exists()) {
            return response()->json([
                'success' => false,
                'error'   => 'RESTRICTED_DELETION',
                'message' => 'No se puede eliminar la categoría porque tiene artículos asociados.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada correctamente.'
        ], 200);
    }
}
