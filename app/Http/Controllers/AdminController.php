<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Todo;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // list users
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // show selected user's todos
    public function userTodos($id)
    {
        $user = User::findOrFail($id);
        $todos = Todo::where('user_id', $id)->get();

        return view('admin.user_todos', compact('user', 'todos'));
    }

    // ADMIN ADD TODO FOR USER
    public function addTodo(Request $request, $id)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Todo::create([
            'title' => $request->title,
            'user_id' => $id
        ]);

        return back()->with('success', 'Todo added successfully!');
    }

    // ADMIN EDIT TODO (FORM)
    public function editTodo($id)
    {
        $todo = Todo::findOrFail($id);
        return view('admin.edit_todo', compact('todo'));
    }

    // ADMIN UPDATE TODO
    public function updateTodo(Request $request, $id)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Todo::findOrFail($id)->update([
            'title' => $request->title
        ]);

        return redirect('/admin/users/' . Todo::find($id)->user_id . '/todos')->with('success', 'Todo updated successfully!');
    }

    // ADMIN TOGGLE TODO
    public function toggleTodo($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->is_completed = !$todo->is_completed;
        $todo->save();

        return back()->with('success', 'Todo status changed successfully!');
    }

    // ADMIN DELETE TODO
    public function deleteTodo($id)
    {
        Todo::findOrFail($id)->delete();
        return back()->with('success', 'Todo deleted  successfully!');
    }

    public function toggleUser($id)
    {
        $user = User::findOrFail($id);

        // Admin ko block mat hone do
        if ($user->role === 'admin') {
            return back();
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'User status updated successfully!');
    }


}
