<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class studentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $students = Student::all(); // récupérer tous les étudiants
        return view('students.index', compact('students'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create'); // formulaire création
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|max:20',
            'course' => 'nullable|max:100',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant ajouté avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|max:20',
            'course' => 'nullable|max:100',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
         $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant supprimé avec succès !');
    }
}

