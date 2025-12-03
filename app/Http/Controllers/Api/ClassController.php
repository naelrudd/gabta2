<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassResource;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = ClassModel::where('teacher_id', Auth::id())
            ->withCount('sessions')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => ClassResource::collection($classes),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_code' => 'required|string|unique:classes,class_code',
            'class_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $class = ClassModel::create([
            'teacher_id' => Auth::id(),
            'class_code' => $validated['class_code'],
            'class_name' => $validated['class_name'],
            'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Class created successfully',
            'data' => new ClassResource($class),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $class = ClassModel::with(['sessions' => function ($query) {
            $query->latest();
        }])
            ->where('teacher_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ClassResource($class),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $class = ClassModel::where('teacher_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'class_code' => 'required|string|unique:classes,class_code,' . $id,
            'class_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $class->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Class updated successfully',
            'data' => new ClassResource($class),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $class = ClassModel::where('teacher_id', Auth::id())->findOrFail($id);
        $class->delete();

        return response()->json([
            'success' => true,
            'message' => 'Class deleted successfully',
        ]);
    }
}
