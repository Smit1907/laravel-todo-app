@extends('layouts.app')

@section('content')

<style>

/* Card */
.todo-card {
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 15px;
    transition: all 0.25s ease;
}
.todo-card:hover {
    transform: translateY(-3px);
}

/* Add animation */
.add-anim {
    animation: addGrow 0.4s ease;
}

@keyframes addGrow {
    from {
        transform: scale(0.95);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

/* Strike animation */
.todo-text {
    position: relative;
}

.todo-text::after {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    height: 2px;
    width: 0%;
    background: currentColor;
    transition: width 0.3s ease;
}

.todo-text.completed::after {
    width: 100%;
}

.todo-text.completed {
    opacity: 0.6;
}

/* Delete animation */
.delete-card {
    transform: scale(0.95);
    opacity: 0;
}
.collapsing {
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden;
}

</style>


<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="glass p-4 shadow">

            <h4 class="text-center mb-4">
                📝 {{ $user->name }}'s Todos
            </h4>

            {{-- Add --}}
            <form method="POST"
                  action="/admin/users/{{ $user->id }}/todos/add"
                  class="mb-4">
                @csrf

                <div class="form-floating mb-3">
                    <input type="text"
                           name="title"
                           class="form-control"
                           required>
                    <label>Add New Task</label>
                </div>

                <button class="btn btn-premium w-100">
                    ➕ Add Todo
                </button>
            </form>

            {{-- Todos --}}
            @foreach($todos as $todo)

                <div class="glass todo-card"
                     id="card-{{ $todo->id }}">

                    <div class="d-flex justify-content-between align-items-center">

                        <div id="text-{{ $todo->id }}"
                             class="todo-text {{ $todo->is_completed ? 'completed' : '' }}">
                            {{ $todo->title }}
                        </div>

                        <div class="d-flex gap-2">

                            {{-- DONE --}}
                            <form method="POST"
                                  action="/admin/todos/{{ $todo->id }}/toggle"
                                  onsubmit="return strikeAnim(event, {{ $todo->id }})">
                                @csrf
                                <button class="btn btn-sm btn-success">
                                    {{ $todo->is_completed ? 'Undo' : 'Done' }}
                                </button>
                            </form>

                            {{-- EDIT --}}
                            <a href="/admin/todos/{{ $todo->id }}/edit"
                               class="btn btn-sm btn-info">
                               Edit
                            </a>

                            {{-- DELETE --}}
                            <form method="POST"
                                  action="/admin/todos/{{ $todo->id }}/delete"
                                  onsubmit="return deleteAnim(event, {{ $todo->id }})">
                                @csrf
                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

            <div class="text-center mt-4">
                <a href="/admin/users" class="btn btn-outline-secondary">
                    ⬅ Back
                </a>
            </div>

        </div>

    </div>
</div>


<script>

/* ADD animation after reload */
document.addEventListener("DOMContentLoaded", function(){

    const newId = "{{ session('new_todo_id') }}";

    if(newId){
        const card = document.getElementById("card-"+newId);
        if(card){
            card.classList.add("add-anim");
        }
    }

});


/* DONE strike animation */
function strikeAnim(e, id){

    const text = document.getElementById("text-"+id);

    if(text){
        text.classList.add("completed");
    }

    setTimeout(()=>{
        e.target.submit();
    },300);

    return false;
}


/* DELETE animation */
function deleteAnim(e, id){

    e.preventDefault();

    const card = document.getElementById("card-"+id);

    const height = card.offsetHeight;
    card.style.height = height + "px";

    card.offsetHeight;

    card.classList.add("delete-card");

    setTimeout(()=>{

        card.classList.add("collapsing");

        setTimeout(()=>{
            e.target.submit();
        },300);

    },200);

    return false;
}

</script>

@endsection