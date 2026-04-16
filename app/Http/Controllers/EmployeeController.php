<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employée;

class EmployeeController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $employees = Employée::all();
        return view('employee.index', compact('employees'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('employee.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom'     => 'required',
            'prenom'  => 'required',
            'email'   => 'required|email|unique:employées,email',
            'poste'   => 'required',
            'salaire' => 'required|numeric'
        ]);

        Employée::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Employée créée avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(Employée $employee)
    {
        return view('employee.edit', compact('employee'));
    }

    // Mettre à jour
    public function update(Request $request, Employée $employee)
    {
        $request->validate([
            'nom'     => 'required',
            'prenom'  => 'required',
            'email'   => 'required|email|unique:employées,email,' . $employee->id,
            'poste'   => 'required',
            'salaire' => 'required|numeric'
        ]);

        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Employée modifiée avec succès.');
    }

    // Supprimer
    public function destroy(Employée $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employée supprimée !');
    }
}