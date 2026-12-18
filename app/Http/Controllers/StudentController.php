<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();

        return view('dashboard', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' =>  'requerd|string|max:255',
            'email' => 'requerd|email|unique:students,email',
            'phone' => 'requerd|string|max20',
            'address' => 'requerd|string|max:255',

        ]);

        student::create($validated);

        return redirect()->back()->with('success', 'Stuedent added successfully.');
    }









}
