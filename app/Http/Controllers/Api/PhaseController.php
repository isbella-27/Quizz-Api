<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phase;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PhaseController extends Controller
{
    public function index()
    {
        return response()->json(Phase::all());
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:255',
                'niveau' => 'required|integer',
            ]);

            $phase = Phase::create($request->all());

            return response()->json($phase, 201);
        } catch (ValidationException $err) {
            return response()->json([
                'message' => "Données non valides",
                'error' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function show(string $id)
    {
        $phase = Phase::find($id);
        return $phase ?? response()->json(['message' => 'Enregistrement non trouvé !'], 404);
    }

    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:255',
                'niveau' => 'required|integer',
            ]);

            $phase = Phase::find($id);
            if (!$phase) {
                return response()->json(['message' => 'Enregistrement non trouvé !'], 404);
            }

            $phase->update($request->all());
            return response()->json(['message' => 'Mise à jour effectuée !']);
        } catch (ValidationException $err) {
            return response()->json([
                'message' => "Données non valides",
                'error' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function destroy(string $id)
    {
        $phase = Phase::find($id);
        if (!$phase) {
            return response()->json(['message' => 'Enregistrement non trouvé !'], 404);
        }

        $phase->delete();
        return response()->json(['message' => 'Suppression effectuée !']);
    }
}
