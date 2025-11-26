<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Security: Ensure user is Instructor or Admin
        if (!$user->isInstructor() && !$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        // 2. Fetch Materials
        // "Get all materials where the related course is taught by Me"
        $materials = Material::whereHas('course', function ($query) use ($user) {
            $query->where('instructor_id', $user->Academic_ID);
        })->with('course')->latest()->get();

        // 3. Return View
        return view('materials.index', compact('materials'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|file|mimes:pdf,doc,docx,ppt,pptx,mp4,zip|max:20480',
        ]);

        $path = $request->file('file')->store('materials', 'public');

        Material::create([
            'course_id' => $course->id,
            'title'     => $data['title'],
            'file_path' => $path,
            'file_type' => $request->file('file')->getClientOriginalExtension(),
        ]);

        return back()->with('success', 'Material uploaded successfully.');
    }

    public function destroy(Material $material)
    {
        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('success', 'Material deleted successfully.');
    }
}
