<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{

    public function index()
    {
        $todos = Todo::where('user_id', Auth::id())->get();

        $total = $todos->count();
        $completed = $todos->where('is_completed', true)->count();
        $pending = $todos->where('is_completed', false)->count();

        return view('todos', compact('todos','total','completed','pending'));
    }


    /* ========================
       ADD TODO (AJAX)
    ======================== */

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::create([
            'title' => $request->title,
            'user_id' => Auth::id(),
            'is_completed' => false
        ]);

        return response()->json([
            'id' => $todo->id,
            'title' => $todo->title,
            'completed' => $todo->is_completed
        ]);
    }


    /* ========================
       EDIT PAGE
    ======================== */

    public function edit($id)
    {
        $todo = Todo::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        return view('edit_todo', compact('todo'));
    }


    /* ========================
       UPDATE TITLE
    ======================== */

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $todo->update([
            'title' => $request->title
        ]);

        return redirect('/todos')
               ->with('success', 'Todo updated successfully!');
    }


    /* ========================
       TOGGLE COMPLETE (AJAX)
    ======================== */

    public function toggle($id)
    {
        $todo = Todo::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $todo->is_completed = !$todo->is_completed;
        $todo->save();

        return response()->json([
            'completed' => $todo->is_completed
        ]);
    }


    /* ========================
       DELETE TODO (AJAX)
    ======================== */

    public function delete($id)
    {
        $todo = Todo::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $todo->delete();

        return response()->json([
            'success' => true
        ]);
    }

}
