<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ArticleRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller {
    protected ArticleRepositoryInterface $articleRepo;
    /**
     * Display a listing of the resource.
     */
    public function __construct(ArticleRepositoryInterface $articleRepo) {
        $this->articleRepo = $articleRepo;
    }

    public function index() {
        $articles = $this->articleRepo->all();

        return response()->json([
            'success' => true,
            'data'    => $articles
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'content'        => ['required', 'string'],
            'status'         => ['required', 'string', 'in:borrador,publicado'],
            'published_at'   => ['nullable', 'date'],
            'categories'     => ['required', 'array', 'min:1'],
            'categories.*'   => ['integer', 'exists:categories,id']
        ]);

        $validated['user_id'] = $request->user()->id;

        $article = $this->articleRepo->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Artículo creado con éxito.',
            'data'    => $this->articleRepo->find($article->id)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse {
        $article = $this->articleRepo->find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'El artículo solicitado no existe.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $article
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): JsonResponse {
        $article = $this->articleRepo->find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'El artículo que intenta actualizar no existe.'
            ], 404);
        }

        // Validación para actualización (permite campos opcionales si es actualización parcial)
        $validated = $request->validate([
            'title'          => ['sometimes', 'string', 'max:255'],
            'content'        => ['sometimes', 'string'],
            'status'         => ['sometimes', 'string', 'in:borrador,publicado'],
            'published_at'   => ['nullable', 'date'],
            'categories'     => ['sometimes', 'array', 'min:1'],
            'categories.*'   => ['integer', 'exists:categories,id']
        ]);

        $this->articleRepo->update($article, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Artículo actualizado con éxito.',
            'data'    => $this->articleRepo->find($article->id)
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse {
        $article = $this->articleRepo->find($id);

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'El artículo que intenta eliminar no existe.'
            ], 404);
        }

        $this->articleRepo->delete($article);

        return response()->json([
            'success' => true,
            'message' => 'Artículo eliminado correctamente.'
        ], 200);
    }
}
