@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="glass p-4 shadow">

            <h4 class="text-center mb-4">✏ Edit Todo</h4>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/todos/{{ $todo->id }}/update">
                @csrf

                <div class="form-floating mb-4">
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ $todo->title }}"
                           required>
                    <label>Task Title</label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/todos" class="btn btn-outline-secondary">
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