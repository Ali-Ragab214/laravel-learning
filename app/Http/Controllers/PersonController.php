<?php

namespace App\Http\Controllers;

use App\Models\person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use Symfony\Polyfill\Intl\Idn\Resources\unidata\Regex;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    if(!Gate::allows('admin'))
     {
     abort(403, 'Unauthorized');
     }
        $people = person::all();
        return view('people', compact('people'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('createPerson');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:4|max:20|string',
            'age' => 'required|integer|min:18|max:100',
            'salary' => 'required|numeric|min:0',
            'adress' => 'required|string|min:5',
            'email' => 'required|email|unique:people,email|regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/'
        ]);

        $validated['password'] = bcrypt($validated['password']);

        person::create($validated);

        return redirect()->route('persons.index')->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(person $person)
    {
        return view('showPerson', compact('person'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(person $person)
    {
        return view('editPerson', compact('person'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, person $person)
    {
        $validated = $request->validate([
            'name' => 'required|min:4|max:20|string',
            'age' => 'required|integer|min:18|max:100',
            'salary' => 'required|numeric|min:0',
            'adress' => 'required|string|min:5',
            'email' => 'required|email|unique:people,email,' . $person->person_id . '|regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/'
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $person->update($validated);


        return redirect()->route('persons.index')->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(person $person)
    {
        $person->delete();

    return redirect()
        ->route('persons.index')
        ->with('success', 'Employee deleted successfully!');

    }
}

//persons.index -> to show all people
//persons.create -> to show form to create new person
//persons.store -> to save new person
//persons.show -> to show details of a person
//persons.edit -> to show form to edit a person
//persons.update -> to update a person
//persons.destroy -> to delete a person
//write those in url in
