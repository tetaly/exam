<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with('department:id,nom')
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('employees.index', compact('employees'));
    }

    public function create(): View|RedirectResponse
    {
        if (! Department::exists()) {
            return redirect()->route('departments.create')
                ->with('error', 'Créez d’abord un département avant d’ajouter un employé.');
        }

        $departments = Department::orderBy('nom')->get();

        return view('employees.create', compact('departments'));
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employé ajouté avec succès.');
    }

    public function show(Employee $employee): View
    {
        $employee->load('department:id,nom');

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $departments = Department::orderBy('nom')->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        } else {
            unset($data['photo']);
        }

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employé modifié avec succès.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }
}
