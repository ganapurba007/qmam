<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = User::orderBy('created_at', 'desc')->get();
        return view('admin.employee.index', compact('employees'));
    }

    public function create()
    {
        $roles = Role::orderBy('name', 'asc')->where('role_name', '!=', 'customer')->get();
        return view('admin.employee.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role_id' => 'required',
            // 'password' => 'required|string|min:8|confirmed',
        ]);

        User::create($validated);
        return redirect()->route('employees.index')->with('success', 'Employee created successfully');
    }

    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = User::find($id);
        $roles = Role::orderBy('name', 'asc')->get();
        return view('admin.employee.edit', compact('employee', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role_id' => 'required',
        ]);

        $employee = User::find($id);
        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully');
    }

    public function destroy(string $id)
    {
        $employee = User::find($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully');
    }
}
