<?php

namespace App\Http\Controllers\Api;
use App\Models\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([ Student::all() ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique',
            'phone' => 'required|nullable'
        ]);
        $student = student::create($request->only([
            'name',
            'email',
            'phone',
        ]));
        return response()->json([
            'message' => 'Saved successfull',
            'data' => $student
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);
        if(! $student){
            return response()->json([
                'message' => 'no data found'
            ], 404);
        }
        return response()->json([
            $student
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        if(! $student){
            return response()->json([
                'message' => 'no data found'
            ], 404);
        }

        $student->validate([
            'name' => 'required',
            'email' => 'required|email|unique',
            'phone' => 'required|nullable'
        ]);
        $student = student::update($request->only([
            'name',
            'email',
            'phone',
        ]));
        return response()->json([
            'message' => 'Updated successfull',
            'data' => $student
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        if(! $student){
            return response()->json([
                'message' => 'no data found'
            ], 404);
        }
        $student->delete();

        return response()->json([
            'status' => true,
            'message' => 'Student deleted successfully'
        ], 200);
    }
}
