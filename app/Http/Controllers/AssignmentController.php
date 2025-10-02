<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assignments = DB::table('assignment')
            ->leftJoin('status', 'assignment.status_id', '=', 'status.id')
            ->select('assignment.*', 'status.status_name')
            ->get();

        return response()->json($assignments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'assignment_name' => 'required|string',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status_id' => 'nullable|exists:status,id'
        ]);

        DB::beginTransaction();

        try {
            $assignment = new Assignment();
            $assignment->assignment_name = $request->assignment_name;
            $assignment->description = $request->description;
            $assignment->due_date = $request->due_date;
            $assignment->status_id = $request->status_id;

            $assignment->save();

            DB::commit();
            return response()->json([
                'message' => 'Assignment created successfully',
                'data' => $assignment
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            throw new HttpResponseException(response()->json([
                'error' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'
            ], 500));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!Auth::check()) {
            Log::warning('Unauthorized update attempt', ['user_id' => Auth::id()]);
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'assignment_name' => 'required|string',
            'description'     => 'nullable|string',
            'due_date'        => 'required|date',
            'status_id'       => 'nullable|exists:status,id'
        ]);

        try {
            $assignment = Assignment::findOrFail($id);

            $assignment->update([
                'assignment_name' => $request->assignment_name,
                'description'     => $request->description,
                'due_date'        => $request->due_date,
                'status_id'       => $request->status_id,
            ]);

            return response()->json([
                'message' => 'Assignment updated successfully',
                'data'    => $assignment
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Assignment not found', ['assignment_id' => $id]);
            return response()->json([
                'error' => 'Assignment not found.'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Update error', [
                'assignment_id' => $id,
                'error_message' => $e->getMessage()
            ]);
            return response()->json([
                'error' => 'An error occurred while updating the assignment. Please try again.'
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $assignment = Assignment::findOrFail($id);

            DB::beginTransaction();
            $assignment->delete();
            DB::commit();

            return response()->json([
                'message' => 'Assignment deleted successfully'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new HttpResponseException(response()->json([
                'error' => 'Assignment not found.'
            ], 404));
        }
    }
}
