@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Dashboard
            </h3>
        </div>

        {{-- Kartu ringkasan --}}
        <div class="row">
            @foreach ($cards as $card)
                <div class="col-md-3 stretch-card grid-margin">
                    <div class="card bg-gradient-{{ $card['color'] }} card-img-holder text-white">
                        <div class="card-body d-flex flex-column">
                            <img src="{{ asset('purple/src/assets/images/dashboard/circle.svg') }}" class="card-img-absolute"
                                alt="circle-image" />

                            {{-- Judul + ikon --}}
                            <div class="d-flex justify-content-between align-items-start mb-3" style="min-height: 3.5rem;">
                                <div class="me-2">
                                    <h4 class="mb-0">{{ $card['title'] }}</h4>
                                    <small class="text-light-50 d-block">{{ $card['subtitle'] }}</small>
                                </div>

                                <span class="bg-gradient-light p-2 rounded">
                                    <i class="mdi {{ $card['icon'] }} text-{{ $card['color'] }}"></i>
                                </span>
                            </div>

                            {{-- Angka + catatan, selalu di dasar kartu --}}
                            <div class="d-flex justify-content-between align-items-end mt-auto">
                                <h2 class="fw-bold mb-0 text-light lh-1 me-3">{{ $card['value'] }}</h2>
                                <small class="text-end">{{ $card['note'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Grafik --}}
        <div class="row">
            <div class="col-md-7 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Expiring per Month</h4>
                        <small class="text-muted">Documents reaching their expiry date in the next 12 months</small>
                        <div class="mt-3" style="height: 280px;">
                            <canvas id="expiringChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Status per Departement</h4>
                        <small class="text-muted">Active, reminder period and expired documents</small>
                        <div class="mt-3" style="height: 280px;">
                            <canvas id="departementChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="card-title mb-0">Needs Attention</h4>
                            <a href="{{ route('reminders.index') }}" class="btn btn-sm btn-gradient-primary">Start
                                Renewal</a>
                        </div>
                        <small class="text-muted">Expired or in reminder period, no renewal started yet</small>
                        <div class="table-responsive mt-3">
                            <table id="order-listing" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Dept</th>
                                        <th>Expiry</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($needsAttention as $row)
                                        <tr>
                                            <td class="text-wrap">
                                                <a href="{{ $row['url'] }}"
                                                    class="text-decoration-none">{{ $row['name'] }}</a>
                                                <small class="text-muted d-block">{{ $row['id'] }}</small>
                                            </td>
                                            <td>{{ $row['departement'] }}</td>
                                            <td>
                                                {{ $row['expiry'] }}
                                                <small class="text-muted d-block">{{ $row['days'] }}</small>
                                            </td>
                                            <td><span class="badge {{ $row['badge'] }}">{{ $row['label'] }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Nothing needs attention.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="card-title mb-0">Renewals In Progress</h4>
                            <a href="{{ route('renewals.list', ['status' => 'IN_PROGRESS']) }}"
                                class="btn btn-sm btn-gradient-info">View All</a>
                        </div>
                        <small class="text-muted">Sorted by estimated finish date</small>
                        <div class="table-responsive mt-3">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Dept</th>
                                        <th>Start</th>
                                        <th>Estimated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($renewalsInProgress as $row)
                                        <tr>
                                            <td class="text-wrap">
                                                <a href="{{ $row['url'] }}"
                                                    class="text-decoration-none">{{ $row['name'] }}</a>
                                                <small class="text-muted d-block">{{ $row['id'] }}</small>
                                            </td>
                                            <td>{{ $row['departement'] }}</td>
                                            <td>{{ $row['start'] }}</td>
                                            <td>
                                                {{ $row['estimated'] }}
                                                @if ($row['estimate_text'])
                                                    <span
                                                        class="badge {{ $row['estimate_badge'] }} d-block mt-1">{{ $row['estimate_text'] }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No renewal in progress.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const expiring = @json($expiringChart);
            const departement = @json($departementChart);

            const colors = {
                active: '#1bcfb4',
                reminder: '#fed713',
                expired: '#fe7c96',
                primary: '#b66dff'
            };

            new Chart(document.getElementById('expiringChart'), {
                type: 'bar',
                data: {
                    labels: expiring.labels,
                    datasets: [{
                        label: 'Documents',
                        data: expiring.values,
                        backgroundColor: colors.primary,
                        borderRadius: 4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Satu departemen (user biasa): donut. Banyak departemen (admin): stacked bar.
            if (departement.labels.length === 1) {
                const sum = (list) => list.reduce((a, b) => a + b, 0);

                new Chart(document.getElementById('departementChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Reminder Period', 'Expired'],
                        datasets: [{
                            data: [sum(departement.active), sum(departement.reminder), sum(
                                departement.expired)],
                            backgroundColor: [colors.active, colors.reminder, colors.expired]
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            } else {
                new Chart(document.getElementById('departementChart'), {
                    type: 'bar',
                    data: {
                        labels: departement.labels,
                        datasets: [{
                                label: 'Active',
                                data: departement.active,
                                backgroundColor: colors.active
                            },
                            {
                                label: 'Reminder Period',
                                data: departement.reminder,
                                backgroundColor: colors.reminder
                            },
                            {
                                label: 'Expired',
                                data: departement.expired,
                                backgroundColor: colors.expired
                            }
                        ]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },
                        scales: {
                            x: {
                                stacked: true
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
