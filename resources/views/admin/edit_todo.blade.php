@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="glass p-4 shadow">

            <h4 class="text-center mb-4">
                🛠 Admin Edit Todo
            </h4>

            <p class="text-center text-muted mb-4">
                User: <strong>{{ $todo->user->name ?? 'Unknown' }}</strong>
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/admin/todos/{{ $todo->id }}/update">
                @csrf

                <div class="form-floating mb-4">
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ $todo->title }}"
                           required>
                    <label>Task Title</label>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_completed"
                           value="1"
                           id="completedCheck"
                           {{ $todo->is_completed ? 'checked' : '' }}>

                    <label class="form-check-label" for="completedCheck">
                        Mark as Completed
                    </label>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="/admin/users/{{ $todo->user_id }}/todos"
                       class="btn btn-outline-secondary">
                        ⬅ Back
                    </a>

                    <button class="btn btn-premium">
                        💾 Update
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

@endsection