<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::all();
        return view('documents.index', compact('documents'));
    }

    public function show($id)
    {
        $document = Document::findOrFail($id);
        return view('documents.show', compact('document'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:50',
            'titre' => 'required|string|max:150',
            'description' => 'nullable|string',
            'type' => 'required|in:facture,contrat,rapport,autre',
            'fichier' => 'required|string',
            'statut' => 'required|in:en_attente,valide,rejete',
            'date_depot' => 'required|date',
            'montant' => 'nullable|numeric',
            'est_actif' => 'boolean',
        ]);
        $validated['fichier'] = $request->file('fichier')->store('Documents', 'public');
        Document::create($validated);

        return redirect()->route('documents.index');
    }

    public function edit($id)
    {

        $document = Document::findOrFail($id);
        return view("documents.edit", compact("document"));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'reference' => 'string|max:50',
            'titre' => 'string|max:150',
            'description' => 'nullable|string',
            'type' => 'in:facture,contrat,rapport,autre',
            'fichier' => 'string',
            'statut' => 'in:en_attente,valide,rejete',
            'date_depot' => 'date',
            'montant' => 'nullable|numeric',
            'est_actif' => 'boolean',
        ]);
        $validated['fichier'] = $request->file('fichier')->store('Documents', 'public');
        $document = Document::findOrFail($id);
        $document->update($validated);
        return redirect()->route('documents.index');
    }

    public function destroy($id)
    {

        $document = Document::findOrFail($id);
        $document->delete();
        return redirect()->route('documents.index');
    }
}
