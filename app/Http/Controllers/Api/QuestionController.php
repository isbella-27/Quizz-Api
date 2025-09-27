<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class QuestionController extends Controller
{
    public function index()
    {
        return response()->json(Question::all(), 200);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string',
                'options' => 'required|array|min:2',
                'correct_index' => 'required|integer|min:0|max:3',
            ]);

            // Encodage manuel si la colonne est de type JSON
            $question = Question::create([
                'text' => $validated['text'],
                'options' => json_encode($validated['options']),
                'correct_index' => $validated['correct_index'],
            ]);

            return response()->json([
                'message' => 'Question enregistrée avec succès',
                'question' => $question,
            ], 201);

        } catch (ValidationException $err) {
            return response()->json([
                'message' => 'Données non valides',
                'errors' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            Log::error('Erreur lors de l\'enregistrement de la question', ['exception' => $th]);
            return response()->json([
                'message' => 'Erreur serveur',
            ], 500);
        }
    }

    public function show(string $id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'Enregistrement non trouvé !'], 404);
        }

        return response()->json($question, 200);
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'text' => 'required|string',
                'options' => 'required|array|min:2',
                'correct_index' => 'required|integer|min:0|max:3',
            ]);

            $question = Question::find($id);

            if (!$question) {
                return response()->json(['message' => 'Enregistrement non trouvé !'], 404);
            }

            $question->update([
                'text' => $validated['text'],
                'options' => json_encode($validated['options']),
                'correct_index' => $validated['correct_index'],
            ]);

            return response()->json(['message' => 'Mise à jour effectuée !'], 200);

        } catch (ValidationException $err) {
            return response()->json([
                'message' => 'Données non valides',
                'errors' => $err->errors(),
            ], 422);
        } catch (\Throwable $th) {
            Log::error('Erreur lors de la mise à jour de la question', ['exception' => $th]);
            return response()->json(['message' => 'Erreur serveur'], 500);
        }
    }

    public function destroy(string $id)
    {
        $question = Question::find($id);

        if (!$question) {
            return response()->json(['message' => 'Enregistrement non trouvé !'], 404);
        }

        $question->delete();

        return response()->json(['message' => 'Suppression effectuée !'], 200);
    }

    public function create() {}
    public function edit(string $id) {}
}
