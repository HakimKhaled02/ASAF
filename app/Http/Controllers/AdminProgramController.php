<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class AdminProgramController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|regex:/^[a-z0-9-]+$/|unique:programs,slug',
            'description' => 'required|string',
            'category' => 'required|string|in:Accounting,Finance',
            'type' => 'required|string',
            'level' => 'required|string',
            'duration' => 'required|string',
            'price' => 'required|numeric|min:0',
            'instructor' => 'required|string|max:255',
            'instructor_company' => 'required|string|max:255',
            'certification' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'content' => 'required|string',
            'learning_outcomes' => 'required|string',
        ]);

        // Process learning outcomes - split by newlines and filter empty lines
        $learningOutcomesText = $request->input('learning_outcomes');
        $learningOutcomesArray = array_filter(
            array_map('trim', explode("\n", $learningOutcomesText)),
            function($line) {
                return !empty($line);
            }
        );
        $learningOutcomesArray = array_values($learningOutcomesArray); // Re-index array

        $validated['rating'] = 4.5; // Default rating
        $validated['instructor_photo'] = 'assets/prof4.jpeg'; // Default photo
        $validated['learning_outcomes'] = $learningOutcomesArray;
        $validated['is_hardcoded'] = false; // User-added programs are not hardcoded

        Program::create($validated);

        return redirect()->route('admin.programs.index')->with('success', 'Program created successfully!');
    }

    public function destroy($slug)
    {
        $program = Program::where('slug', $slug)->first();
        
        if (!$program) {
            return back()->with('error', 'Program not found.');
        }

        // Prevent deletion of hardcoded programs
        if ($program->is_hardcoded) {
            return back()->with('error', 'Cannot delete hardcoded program.');
        }

        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program deleted successfully!');
    }
}
