@extends('layouts.app')

@section('content')

    <div class="card">

        <h4>Edit Visit</h4>


        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card card-outline card-info shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Edit User Profile</h3>
            </div>

            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label>Role</label>
                        <select name="role" class="form-control custom-select">
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <div class="alert alert-light border text-muted py-2 mb-3">
                        <i class="fas fa-info-circle mr-2"></i> Leave password fields blank if you don't want to change it.
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>New Password</label>
                            <div class="input-group">
                                <input type="password" id="edit_pw" name="password" class="form-control">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="toggleVisibility('edit_pw', 'eye-e1')">
                                        <i id="eye-e1" class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" id="edit_cpw" name="password_confirmation" class="form-control">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="toggleVisibility('edit_cpw', 'eye-e2')">
                                        <i id="eye-e2" class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-info px-4">Save Changes</button>
                    <a href="{{ route('users.index') }}" class="btn btn-default float-right">Back</a>
                </div>
            </form>
        </div>
    @endsection


    <script>
        function toggleVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
