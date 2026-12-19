<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Professor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
        ], [
            'name.required' => 'يرجى إدخال اسم القسم.',
            'name.unique'   => 'هذا القسم موجود بالفعل.',
        ]);

        Department::create(['name' => trim($validated['name'])]);

        return redirect()->route('professors.index')
            ->with('success', 'تمت إضافة القسم بنجاح.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department->id)],
        ], [
            'name.required' => 'يرجى إدخال اسم القسم.',
            'name.unique'   => 'يوجد قسم آخر بهذا الاسم.',
        ]);

        $oldName = $department->name;
        $newName = trim($validated['name']);

        $department->update(['name' => $newName]);

        if ($oldName !== $newName) {
            Professor::where('department', $oldName)->update(['department' => $newName]);
        }

        return redirect()->route('professors.index')
            ->with('success', 'تم تعديل اسم القسم بنجاح.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        Professor::where('department', $department->name)->update(['department' => null]);
        $department->delete();

        return redirect()->route('professors.index')
            ->with('success', 'تم حذف القسم بنجاح.');
    }
}

