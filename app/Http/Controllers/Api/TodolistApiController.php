<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todolist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class TodolistApiController extends Controller
{
    /**
     * Affiche toutes les tâches de l'utilisateur connecté
     * GET /api/todolist
     */
    public function index(): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $todos = $user->todolists()->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $todos,
                'message' => 'Tâches récupérées avec succès',
                'count' => $todos->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crée une nouvelle tâche
     * POST /api/todolist
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $todolist = Todolist::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'user_id' => $user->id,
                'is_completed' => false,
            ]);

            return response()->json([
                'success' => true,
                'data' => $todolist,
                'message' => 'Tâche créée avec succès'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Affiche une tâche spécifique
     * GET /api/todolist/{id}
     */
    public function show(Todolist $todolist): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user || $user->id !== $todolist->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $todolist,
                'message' => 'Tâche récupérée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Met à jour une tâche
     * PUT /api/todolist/{id}
     */
    public function update(Request $request, Todolist $todolist): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user || $user->id !== $todolist->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé'
                ], 403);
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_completed' => 'sometimes|boolean',
            ]);

            $todolist->update($validated);

            return response()->json([
                'success' => true,
                'data' => $todolist,
                'message' => 'Tâche mise à jour avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprime une tâche
     * DELETE /api/todolist/{id}
     */
    public function destroy(Todolist $todolist): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user || $user->id !== $todolist->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé'
                ], 403);
            }

            $deleted_title = $todolist->title;
            $todolist->delete();

            return response()->json([
                'success' => true,
                'message' => "Tâche '$deleted_title' supprimée avec succès"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marque une tâche comme complétée ou non
     * PATCH /api/todolist/{id}/toggle
     */
    public function toggle(Todolist $todolist): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user || $user->id !== $todolist->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé'
                ], 403);
            }

            $todolist->update([
                'is_completed' => !$todolist->is_completed
            ]);

            return response()->json([
                'success' => true,
                'data' => $todolist,
                'message' => $todolist->is_completed ? 'Tâche marquée comme complétée' : 'Tâche marquée comme incomplète'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupère les statistiques des tâches
     * GET /api/todolist/stats
     */
    public function stats(): JsonResponse
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $todos = $user->todolists()->get();
            $completed = $todos->where('is_completed', true)->count();
            $total = $todos->count();
            $percentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'total_todos' => $total,
                    'completed_todos' => $completed,
                    'pending_todos' => $total - $completed,
                    'completion_percentage' => $percentage . '%'
                ],
                'message' => 'Statistiques récupérées'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
