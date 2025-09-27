<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ThemeController extends Controller
{
    /**
     * Affiche tous les thèmes avec leur phase associée
     */
    public function index()
    {
        return response()->json(Theme::with('phase')->get(), 200);
    }

    /**
     * Crée un nouveau thème
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'phase_id' => 'required|exists:phases,id',
                'nombre' => 'nullable|integer|min:0',
            ]);

            $theme = Theme::create($request->all());
            return response()->json($theme->load('phase'), 201);

        } catch (ValidationException $err) {
            return response()->json([
                'message' => "Données non valides",
                'errors' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => "Erreur serveur",
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Affiche un thème spécifique
     */
    public function show(string $id)
    {
        try {
            $theme = Theme::with('phase')->find($id);

            if (!$theme) {
                return response()->json([
                    "message" => "Thème non trouvé !",
                ], 404);
            }

            return response()->json($theme, 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => "Erreur serveur",
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Met à jour un thème
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
                'phase_id' => 'sometimes|required|exists:phases,id',
                'nombre' => 'nullable|integer|min:0',
            ]);

            $theme = Theme::find($id);

            if (!$theme) {
                return response()->json([
                    "message" => "Thème non trouvé !",
                ], 404);
            }

            $theme->update($request->all());

            return response()->json([
                "message" => "Mise à jour effectuée !",
                "theme" => $theme->load('phase'),
            ], 200);
        } catch (ValidationException $err) {
            return response()->json([
                'message' => "Données non valides",
                'errors' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => "Erreur serveur",
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Supprime un thème
     */
    public function destroy(string $id)
    {
        try {
            $theme = Theme::find($id);

            if (!$theme) {
                return response()->json([
                    "message" => "Thème non trouvé !",
                ], 404);
            }

            $theme->delete();

            return response()->json([
                "message" => "Suppression effectuée !",
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => "Erreur serveur",
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    // Méthodes inutilisées en API REST
    public function create() {}
    public function edit(string $id) {}
}
