<style>
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 16px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .icon-box {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
</style>

@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row g-3">

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">

                        <div>
                            <h6 class="text-muted mb-1">Visitors Today</h6>
                            <h2 class="fw-bold mb-0 counter" data-target="{{ $totalToday }}">0</h2>
                        </div>

                        <div class="icon-box bg-primary-subtle text-primary">
                            <i class="fas fa-user-friends"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">

                        <div>
                            <h6 class="text-muted mb-1">Currently Inside</h6>
                            <h2 class="fw-bold mb-0 counter" data-target="{{ $inside }}">0</h2>
                        </div>

                        <div class="icon-box bg-success-subtle text-success">
                            <i class="fas fa-door-open"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">

                        <div>
                            <h6 class="text-muted mb-1">Total Visits</h6>
                            <h2 class="fw-bold mb-0 counter" data-target="{{ $total }}">0</h2>
                        </div>

                        <div class="icon-box bg-warning-subtle text-warning">
                            <i class="fas fa-chart-line"></i>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="card mt-4">
            <div class="card-body">

                <div class="row align-items-stretch g-3">

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">Visits Per Day</h3>
                            </div>

                            <div class="card-body d-flex justify-content-center align-items-center">
                                <div style="height: 300px; width: 100%;">
                                    <canvas id="visitsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h3 class="card-title">Visits Per Department</h3>
                            </div>

                            <div class="card-body d-flex justify-content-center align-items-center">
                                <div style="height: 300px; width: 300px;">
                                    <canvas id="departmentPieChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <div>
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Latest Visitors</h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Purpose</th>
                            <th>Time In</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latest as $visit)
                            <tr>
                                <td>{{ $visit->visitor->full_name ?? 'N/A' }}</td>
                                <td>{{ $visit->purpose }}</td>
                                <td>{{ $visit->time_in }}</td>
                                <td>
                                    @if ($visit->status == 'checked_in')
                                        <span class="badge badge-success">Checked_in</span>
                                    @else
                                        <span class="badge badge-secondary">Checked Out</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const labels = @json($visitsPerDay->pluck('date'));
            const data = @json($visitsPerDay->pluck('total'));

            const ctx = document.getElementById('visitsChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Visits',
                        data: data,
                        fill: false,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
    <script>
        let weeklyLabels = [];
        let weeklyData = [];

        @foreach ($visitsPerWeek as $data)
            weeklyLabels.push("{{ \Carbon\Carbon::parse($data->week_start)->format('M d') }}");
            weeklyData.push({{ $data->total }});
        @endforeach
    </script>
    <script>
        const ctxWeekly = document.getElementById('weeklyChart');

        let barColors = weeklyData.map(value => {
            if (value <= 5) return '#28a745';
            if (value <= 15) return '#ffc107';
            return '#dc3545';
        });

        new Chart(ctxWeekly, {
            type: 'bar',
            data: {
                labels: weeklyLabels,
                datasets: [{
                    label: 'Visits per Week',
                    data: weeklyData,
                    backgroundColor: barColors,
                    borderColor: barColors,
                    borderWidth: 1,
                    barPercentage: 0.6,
                    categoryPercentage: 0.5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.raw;
                                let level = '';

                                if (value <= 5) level = 'Low';
                                else if (value <= 15) level = 'Medium';
                                else level = 'High';

                                return ` ${value} visits (${level})`;
                            }
                        }
                    },
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const deptLabels = {!! json_encode($visitsByDepartment->pluck('department')) !!};
        const deptData = {!! json_encode($visitsByDepartment->pluck('total')) !!};

        new Chart(document.getElementById('departmentPieChart'), {
            type: 'pie',
            data: {
                labels: deptLabels,
                datasets: [{
                    data: deptData,
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a',
                        '#36b9cc',
                        '#f6c23e',
                        '#e74a3b',
                        '#858796'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Visits by Department'
                    }
                }
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const counters = document.querySelectorAll('.counter');

            counters.forEach(counter => {
                counter.innerText = "0";

                const updateCounter = () => {
                    const target = +counter.getAttribute('data-target');
                    const current = +counter.innerText;

                    const increment = Math.ceil(target / 100);

                    if (current < target) {
                        counter.innerText = current + increment;
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = target;
                    }
                };

                updateCounter();
            });
        });
    </script>
@endsection
