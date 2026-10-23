<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JoinController extends Controller
{
    public const SUBJECTS = [
        'Demande de stage académique',
        'Demande de stage professionnel',
        "Demande d'emploi",
    ];

    public function show()
    {
        return view('join', ['subjects' => self::SUBJECTS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'subject' => 'required|in:' . implode(',', self::SUBJECTS),
            'motivation' => 'required|string|max:5000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'email' => 'Adresse e-mail invalide.',
            'mimes' => 'Le CV doit être un fichier PDF, DOC ou DOCX.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',
            'in' => 'Veuillez choisir un objet.',
        ]);

        $data['cv_path'] = $request->file('cv')->store('cvs');
        unset($data['cv']);

        JobApplication::create($data);

        return back()->with('success', 'Candidature envoyée. Merci de votre intérêt pour TECHNODATA !');
    }
}
