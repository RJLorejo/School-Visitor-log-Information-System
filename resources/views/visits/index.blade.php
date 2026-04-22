    @extends('layouts.app')

    @section('content')
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="font-weight-bold text-dark mb-0">Visit Logs</h3>
                <a href="{{ route('visits.create') }}" class="btn btn-primary shadow-sm elevation-2">
                    <i class="fas fa-plus-circle mr-1"></i> Add New Visit
                </a>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">

                    <form method="GET" action="{{ route('visits.index') }}">
                        <div class="row g-2 align-items-end">

                            <div class="col-md-4">
                                <label>Search</label>
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-white border-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search visitor, purpose, or host..." value="{{ request('search') }}">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label>Filter Type</label>
                                <select name="filter_type" class="form-control">
                                    <option value="">Select</option>
                                    <option value="day">Day</option>
                                    <option value="week">Week</option>
                                    <option value="month">Month</option>
                                    <option value="year">Year</option>
                                    <option value="range">Range</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Month</label>
                                <input type="month" name="month" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Year</label>
                                <input type="number" name="year" class="form-control" placeholder="2026">
                            </div>

                            <div class="col-md-2">
                                <label>Start</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>End</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    Apply
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

            @if (session('success') || session('error'))
                <div
                    class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} alert-dismissible fade show elevation-1">
                    {{ session('success') ?? session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">

                        <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light border-bottom">

                            <div>
                                <h6 class="mb-0">Total Visits: <span
                                        class="badge badge-primary">{{ $totalVisits ?? '0' }}</span></h6>
                            </div>
                        </div>

                        <table id="reportArea" class="table table-hover mb-0 text-nowrap">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-top-0">Visitor Name</th>
                                    <th class="border-top-0">Purpose</th>
                                    <th class="border-top-0">Time In</th>
                                    <th class="border-top-0">Time Out</th>
                                    <th class="border-top-0">Duration</th>
                                    <th class="border-top-0 text-center">Status</th>
                                    <th class="border-top-0 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($visits as $visit)
                                    <tr>
                                        <td class="align-middle font-weight-bold">{{ $visit->visitor->full_name }}</td>
                                        <td class="align-middle">{{ Str::limit($visit->purpose, 25) }}</td>
                                        <td class="align-middle"><small
                                                class="text-muted">{{ $visit->time_in ?? '-' }}</small>
                                        </td>
                                        <td class="align-middle"><small
                                                class="text-muted">{{ $visit->time_out ?? '-' }}</small>
                                        </td>
                                        <td class="align-middle">{{ $visit->duration ? $visit->duration . ' mins' : '-' }}
                                        </td>
                                        <td class="align-middle text-center">
                                            @if ($visit->status == 'checked_in')
                                                <span class="badge badge-success px-3 py-2">Checked In</span>
                                            @else
                                                <span class="badge badge-secondary px-3 py-2">Checked Out</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="btn-group">
                                                @if ($visit->status == 'checked_in')
                                                    <form action="/visits/{{ $visit->id }}/checkout" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <button type="button" class="btn btn-sm btn-outline-danger mx-1"
                                                            onclick="confirmCheckOut(this.form)">
                                                            <i class="fas fa-sign-out-alt"></i> Out
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="{{ route('visits.edit', $visit->id) }}"
                                                    class="btn btn-sm btn-default shadow-sm mx-1">
                                                    <i class="fas fa-edit text-warning"></i>
                                                </a>

                                                <button type="button" class="btn btn-sm btn-default shadow-sm mx-1"
                                                    onclick="confirmDelete({{ $visit->id }})">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </div>

                                            <form id="deleteForm{{ $visit->id }}"
                                                action="{{ route('visits.destroy', $visit->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                            </form>

                                            <button type="button" class="btn btn-sm btn-default shadow-sm mx-1"
                                                onclick="showPass('{{ $visit->visitor->full_name }}', '{{ $visit->id }}', '{{ $visit->purpose }}',
                                                 '{{ $visit->time_in }}', '{{ $visit->person_to_visit }}', 
                                                 '{{ $visit->department }}', '{{ $visit->expires_at }}', 
                                                 '{{ $visit->passcode }}' )">
                                                <i class="fas fa-ticket-alt text-primary"></i> Pass
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            No records found matching your criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="float-left">

                        <div class="d-flex justify-content-end gap-2 mb-3 ">

                            <div style="padding-right: 3px; ">
                                <a href="{{ route('visits.print', request()->all()) }}" target="_blank"
                                    class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-print mr-1"></i> Print
                                </a>
                            </div>

                            <div style="padding-left: 3px; ">
                                <a href="{{ route('visits.export.pdf', request()->all()) }}"
                                    class="btn btn-danger shadow-sm">
                                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                                </a>
                            </div>

                        </div>
                    </div>
                    <div class="float-right">
                        {{ $visits->links() }}
                    </div>
                </div>
            </div>
            <div class="modal fade" id="gatePassModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="width: 350px;" role="document">
                    <div class="modal-content border-0 shadow-lg">
                        <div id="printablePass" class="p-4 text-center bg-white"
                            style="border: 2px dashed #333; border-radius: 15px;">
                            <div class="mb-2">

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>

                                <h4 class="font-weight-bold mb-0">GATE PASS</h4>

                                <small class="text-muted text-uppercase">Visitor Log Informatiom System</small>
                            </div>

                            <hr style="border-top: 1px dashed #ccc;">

                            <div class="py-2">
                                <h1 class="display-4 font-weight-bold mb-0" style="color: #007bff;">#<span
                                        id="passId"></span></h1>
                                <p class="h5 mb-3" id="passName"></p>

                                <div class="text-left small bg-light p-2 rounded">
                                    <div class="d-flex justify-content-between">
                                        <span>Purpose:</span> <strong id="passPurpose"></strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Person to Visit:</span><strong id="passPerson"></strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Department:</span> <strong id="passDepartment"></strong>

                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>In:</span> <strong id="passTime"></strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Expires:</span> <strong id="passExpire"></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <div id="qrCodeContainer"></div>
                                <br>

                                <p class="small text-danger font-italic">Show this to the Security Guard</p>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-secondary btn-block" onclick="printPass()">
                                <i class="fas fa-print mr-1"></i> Print Pass
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script>
            function confirmCheckOut(form) {
                if (confirm('Verify Check-Out for this visitor?')) {
                    form.submit();
                }
            }

            function confirmDelete(id) {
                if (confirm('Permanent delete this visit record?')) {
                    document.getElementById('deleteForm' + id).submit();
                }
            }

            function showPass(name, id, purpose, time, person, department, expire, passcode) {
                document.getElementById('passName').innerText = name;
                document.getElementById('passId').innerText = id.toString().padStart(4, '0');
                document.getElementById('passPurpose').innerText = purpose;
                document.getElementById('passTime').innerText = time;
                document.getElementById('passPerson').innerText = person;
                document.getElementById('passDepartment').innerText = department;
                document.getElementById('passExpire').innerText = expire;

                document.getElementById('qrCodeContainer').innerHTML =
                    `<img src="/qr-code/${passcode}" width="100">`;

                $('#gatePassModal').modal('show');
            }


            function printPass() {
                let printContents = document.getElementById('printablePass').innerHTML;
                let originalContents = document.body.innerHTML;

                document.body.innerHTML = `
        <div
            style="
            width: 100%;
            height: 100vh; 
            display: flex;
            justify-content: center;
            align-items: center;
        ">
            <div
                style="
                width: 450px;
                hieght: 750px;
                text-align: center; 
                border: 2px dashed;
                padding: 40px;
                border-radius:5px;
            ">
                ${printContents}
            </div>
        </div>
        `;

                window.print();
                document.body.innerHTML = originalContents;
                window.location.reload();
            }
        </script>
    @endsection
