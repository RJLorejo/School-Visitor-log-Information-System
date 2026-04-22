@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="icon fas fa-check"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    </div>
                @endif

                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title text-bold">Visitors Management</h3>


                        <div class="card-tools">
                            <form method="GET" action="/visitors">
                                <div class="input-group input-group-sm" style="width: 300px;">
                                    <input type="text" name="search" class="form-control float-right"
                                        placeholder="Search visitors..." value="{{ request('search') }}">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">

                        <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light border-bottom">
                            <div>
                                <h6 class="mb-0">Total Visitors: <span
                                        class="badge badge-primary">{{ $totalVisitors }}</span></h6>
                            </div>


                        </div>
                        <table class="table table-hover text-nowrap">
                            <thead class="bg-light">
                                <tr>
                                    <th>Visitor Details</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Last Visit</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($visitors as $visitor)
                                    <td>
                                        <a href="{{ route('visitors.show', $visitor->id) }}"
                                            class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                            style="gap:6px;">

                                            <span class="badge badge-primary">
                                                {{ $visitor->visits_count }}
                                            </span>

                                            <span>View</span>
                                        </a>
                                    </td>
                                    <td class="align-middle">
                                        {{ $visitor->full_name }}
                                    </td>
                                    <td class="align-middle">{{ $visitor->contact_number }}</td>
                                    <td class="align-middle">{{ Str::limit($visitor->address, 30) }}</td>

                                    <td class="align-middle">
                                        <small class="badge badge-secondary">
                                            <i class="far fa-clock mr-1"></i>
                                            {{ optional($visitor->visits()->latest()->first())->created_at
                                                ? $visitor->visits()->latest()->first()->created_at->diffForHumans()
                                                : 'N/A' }}
                                        </small>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group">
                                            <a href="/visitors/{{ $visitor->id }}/edit"
                                                class="btn btn-default btn-sm mx-1 shadow-sm">
                                                <i class="fas fa-edit text-warning"></i>
                                            </a>
                                            <button type="button" class="btn btn-default btn-sm mx-1 shadow-sm"
                                                onclick="confirmDelete({{ $visitor->id }})">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>

                                        <form id="deleteForm{{ $visitor->id }}" action="/visitors/{{ $visitor->id }}"
                                            method="POST" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png"
                                                width="50" class="mb-3 opacity-50">
                                            <p class="text-muted">No visitors found.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer clearfix bg-white">
                        <div class="float-right">
                            {{ $visitors->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    function confirmDelete(id) {
        if (confirm('Delete this visit?')) {
            document.getElementById('deleteForm' + id).submit();
        }
    }
</script>
