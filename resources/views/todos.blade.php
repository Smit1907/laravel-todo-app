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
    transition: width 0.4s ease;
}
.todo-text.completed::after {
    width: 100%;
}
.todo-text.completed {
    opacity: 0.6;
}

/* Entry animation */
.new-card {
    opacity: 0;
    transform: translateY(-10px);
}
.new-card.show {
    opacity: 1;
    transform: translateY(0);
}

/* Delete animation */
.delete-card {
    transition: all 0.3s ease;
    transform: scale(0.95);
    opacity: 0;
}

/* Smooth collapse */
.collapsing {
    height: 0 !important;
    margin: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    overflow: hidden;
}

</style>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <div class="glass p-4 shadow">

            <h3 class="text-center mb-4">🚀 My Todos</h3>

            {{-- Add --}}
            <form onsubmit="addTodo(event)" class="mb-4">
                @csrf
                <div class="form-floating mb-3">
                    <input type="text" id="newTodoInput" class="form-control" required>
                    <label>Add New Task</label>
                </div>
                <button class="btn btn-premium w-100">
                    ➕ Add Todo
                </button>
            </form>

            {{-- List --}}
            <div id="todoList">

                @foreach($todos as $todo)

                <div class="glass todo-card" id="card-{{ $todo->id }}">

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="todo-text {{ $todo->is_completed ? 'completed' : '' }}"
                             id="text-{{ $todo->id }}">
                            {{ $todo->title }}
                        </div>

                        <div class="d-flex gap-2">

                            <button onclick="toggleTodo({{ $todo->id }})"
                                    class="btn btn-sm btn-success"
                                    id="btn-{{ $todo->id }}">
                                {{ $todo->is_completed ? 'Undo' : 'Done' }}
                            </button>

                            <a href="/todos/{{ $todo->id }}/edit"
                               class="btn btn-sm btn-info">
                                Edit
                            </a>

                            <button onclick="deleteTodo({{ $todo->id }})"
                                    class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>
</div>

<script>

/* ADD TODO (no reload + smooth entry) */
function addTodo(e){
    e.preventDefault();

    const input = document.getElementById('newTodoInput');
    const title = input.value.trim();
    if(!title) return;

    fetch('/todos',{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Content-Type':'application/json'
        },
        body:JSON.stringify({title})
    })
    .then(res => res.json())
    .then(data => {

        input.value = "";

        const container = document.getElementById("todoList");

        const card = document.createElement("div");
        card.className = "glass todo-card new-card";
        card.id = "card-"+data.id;

        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div class="todo-text" id="text-${data.id}">
                    ${data.title}
                </div>
                <div class="d-flex gap-2">
                    <button onclick="toggleTodo(${data.id})"
                        class="btn btn-sm btn-success"
                        id="btn-${data.id}">
                        Done
                    </button>

                    <a href="/todos/${data.id}/edit"
                       class="btn btn-sm btn-info">
                       Edit
                    </a>

                    <button onclick="deleteTodo(${data.id})"
                        class="btn btn-sm btn-danger">
                        Delete
                    </button>
                </div>
            </div>
        `;

        container.appendChild(card);

        requestAnimationFrame(() => {
            card.classList.add("show");
        });

    });
}


/* TOGGLE (no reload + animation) */
function toggleTodo(id){

    fetch(`/todos/${id}/toggle`,{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {

        const text = document.getElementById("text-"+id);
        const btn = document.getElementById("btn-"+id);

        if(data.completed){
            text.classList.add("completed");
            btn.innerText = "Undo";
        }else{
            text.classList.remove("completed");
            btn.innerText = "Done";
        }

    });
}


/* DELETE (smooth no jump) */
function deleteTodo(id){

    const card = document.getElementById("card-"+id);

    // Step 1: fix height
    const height = card.offsetHeight;
    card.style.height = height + "px";

    // Force reflow
    card.offsetHeight;

    // Step 2: apply fade + scale
    card.classList.add("delete-card");

    setTimeout(()=>{

        // Step 3: collapse height
        card.classList.add("collapsing");

        setTimeout(()=>{

            fetch(`/todos/${id}/delete`,{
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                }
            })
            .then(()=>{
                card.remove();
            });

        },300);

    },200);
}

</script>

@endsection