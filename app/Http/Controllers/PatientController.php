<?php

namespace App\Http\Controllers;

use App\Models\patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $patients = patient::all();
        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|numeric|min:0',
            'illness' => 'required|string|max:255',
            'treatments' => 'required|string|max:255',
        ]);

        patient::create($request->only(['name','age','illness','treatments']));

        return redirect()->route('patients.index')  ->with('success', 'patient added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show( )
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(patient $patient)
    {
        return view('patients.edit',compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, patient $patient)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'illness' => 'required|string|max:255',
            'age' => 'required|numeric|min:0',
            'treatment' => 'required|string|max:255',
        ]);


        $patient->update($request->only(['name', 'illness', 'age', 'treatment']));


        return redirect()->route('patients.index')->with('sucsess','Patient Updated successfully');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(patient  $patient )
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('sucsess','Patient Deleted successfully');


    }
}
