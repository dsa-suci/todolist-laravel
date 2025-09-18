<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todolist;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTodolistRequest;
use App\Http\Requests\UpdateTodolistRequest;

class TodolistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->hasRole('admin')) {
            $todolists = Todolist::all();
        } else {
            $todolists = Todolist::where('user_id', auth()->id())->get();
        }

        return response()->json([
            'status' => true,
            'message' => 'Todolist loaded successfully',
            'data' => $todolists
        ]);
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
            'task' => 'required|string|max:255'
        ]);

        Todolist::create([
            'task' => $request->task,
            'is_completed' => $request->has('is_completed') ? 1 : 0,
            'user_id' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'task created successfully');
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
        $todo = Todolist::findOrFail($id);

        if(auth()->user()->hasRole('user') && $todo->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'task' => 'sometimes|string|max:255',
            'is_completed' => 'sometimes|boolean'
        ]);

        $data = $request->only('task', 'is_completed');

        if(!$request->has('is_completed')) {
            $data['is_completed'] = 0;
        }

        $todo->update($data);

        return redirect()->back()->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todolist::findOrFail($id);

        $todo->delete();

        return redirect()->back()->with('success', 'Task deleted successfully');
    }

    public function storeAPI(Request $request)
    {
        $request->validate([
            'task' => 'required|string|max:255'
        ]);

        $todolist = Todolist::create([
            'task' => $request->task,
            'is_completed' => $request->has('is_completed') ? 1 : 0,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Todolist created successfully!',
            'data' => $todolist
        ]);
    }

    public function updateAPI(Request $request, $id)
    {
        $todo = Todolist::findOrFail($id);

        if(auth()->user()->hasRole('user') && $todo->user_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'task' => 'sometimes|string|max:255',
            'is_completed' => 'sometimes|boolean'
        ]);

        $data = $request->only('task', 'is_completed');

        if(!$request->has('is_completed')) {
            $data['is_completed'] = 0;
        }

        $todo->update($data);

        return response()->json([
            'status'=>true,
            'message' => 'Todolist updated successfully',
            'data' => $todo
        ]);
    }

    public function destroyAPI($id)
    {
        $todo = Todolist::findOrFail($id);
        
        if(auth()->user()->hasRole('user') && $todo->user_id !== Auth::id()){
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $todo->delete();

        return response()->json([
            'status' => true,
            'message' => 'task deleted successfully'
        ]);
    }
}
