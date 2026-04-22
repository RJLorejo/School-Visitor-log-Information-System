@extends('layouts.app')

@section('content')

    <style>
        .input-group .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .input-group {
            border-radius: 12px;
            overflow: hidden;
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-warning">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="mb-">
        <div class="input-group shadow-sm">

            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>

            <input type="text" name="search" class="form-control border-start-0"
                placeholder="Search user name or email..." value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary px-4">
                Search
            </button>
        </div>
    </form>

    <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-1"></i> Add Users
    </a>
    <table class="table mt-4">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>role</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form id="deleteForm{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}"
                            style="display:inline;" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDelete({{ $user->id }})">Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        @if (request('search'))
                            No results found for "<strong>{{ request('search') }}</strong>"
                        @else
                            No data available
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
<script>
    function confirmDelete(id) {
        if (confirm('Delete this user?')) {
            document.getElementById('deleteForm' + id).submit();
        }
    }
</script>
