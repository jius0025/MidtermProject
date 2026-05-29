<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        // $students = Student::all();
        $students = Student::paginate(5);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:students,email',
            'birthdate'  => 'required|date',
            'password'   => 'required|min:6',
        ]);

        // CREATE STUDENT
        Student::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'birthdate'  => $request->birthdate,
        ]);

        // CREATE USER ACCOUNT
        User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully');
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'birthdate'  => 'required|date',
        ]);

        // SAVE OLD EMAIL
        $oldEmail = $student->email;

        // UPDATE STUDENT TABLE
        $student->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'birthdate'  => $request->birthdate,
        ]);

        // FIND RELATED USER
        $user = User::where('email', $oldEmail)->first();

        // UPDATE USER TABLE
        if ($user) {
            $user->update([
                'name'  => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        // DELETE RELATED USER
        User::where('email', $student->email)->delete();

        // DELETE STUDENT
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully');
    }
}