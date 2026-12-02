<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TacheController extends Controller
{
    /**
     * Afficher la liste des tâches.
     */
    public function index()
    {
        return response()->json(
            Tache::latest()->paginate(10)
        );
    }

    /**
     * Créer une tâche.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        $tache = Tache::create($validated);

        return response()->json($tache, 201);
    }

    /**
     * Consulter une tâche.
     */
    public function show(Tache $tache)
    {
        return response()->json($tache);
    }

    /**
     * Modifier une tâche.
     */
    public function update(Request $request, Tache $tache)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'status' => [
                'sometimes',
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],
            'due_date' => ['sometimes', 'nullable', 'date'],
        ]);

        $tache->update($validated);

        return response()->json($tache);
    }

    /**
     * Supprimer une tâche.
     */
    public function destroy(Tache $tache)
    {
        $tache->delete();

        return response()->json(null, 204);
    }
}
