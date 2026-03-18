@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-lg-10">

        <div class="glass p-4 shadow">

            <h3 class="mb-4 text-center">👑 Admin User Management</h3>

            <div class="fw-bold mb-3 row">
                <div class="col-md-3">Name</div>
                <div class="col-md-3">Email</div>
                <div class="col-md-2">Status</div>
                <div class="col-md-2">Todos</div>
                <div class="col-md-2">Action</div>
            </div>

            @foreach($users as $user)

                <div class="glass p-3 mb-3 d-flex align-items-center justify-content-between">

                    <div class="row w-100 align-items-center">

                        <div class="col-md-3 fw-semibold">
                            {{ $user->name }}
                        </div>

                        <div class="col-md-3">
                            {{ $user->email }}
                        </div>

                        <div class="col-md-2">
                            @if($user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Blocked</span>
                            @endif
                        </div>

                        <div class="col-md-2">
                            <a href="/admin/users/{{ $user->id }}/todos"
                               class="btn btn-sm btn-outline-primary btn-smooth">
                               View
                            </a>
                        </div>

                        <div class="col-md-2">
                            @if($user->role !== 'admin')
                                <form method="POST"
                                      action="{{ route('admin.users.toggle', $user->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-warning btn-smooth">
                                        {{ $user->is_active ? 'Block' : 'Unblock' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
</div>

@endsection