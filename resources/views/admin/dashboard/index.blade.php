@extends('layouts.dashboard')
@section('title', 'Dashboard')
{{-- @section('link', route('dashboard.index')) --}}
{{-- @section('previous-title', 'List Data') --}}

@section('content')

    @php
        $stats = [
            [
                'title' => 'Total Orders',
                'value' => $total_order,
                'icon' => 'dripicons-basket',
                'color' => 'blue',
            ],
            [
                'title' => 'Pending Orders',
                'value' => $order_pending,
                'icon' => 'dripicons-clockwise',
                'color' => 'bg-warning',
            ],
            [
                'title' => 'Settled Orders',
                'value' => $order_settlement,
                'icon' => 'dripicons-checkmark',
                'color' => 'green',
            ],
            [
                'title' => 'Cooked Orders',
                'value' => $order_cooked,
                'icon' => 'dripicons-cutlery',
                'color' => 'red',
            ],
        ];
    @endphp

    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="row">
                    @foreach ($stats as $stat)
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                            <div class="stats-icon {{ $stat['color'] }} mb-2">
                                                <i class="icon dripicons {{ $stat['icon'] }}"></i>
                                            </div>
                                        </div>

                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold">
                                                {{ $stat['title'] }}
                                            </h6>
                                            <h6 class="font-extrabold mb-0">
                                                {{ $stat['value'] }}
                                            </h6>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

            </div>
        </section>
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4 class="card-title mb-0">
                            Monthly Orders ({{ $year }})
                        </h4>
                    </div>

                    <div class="card-body">
                        <div style="height:400px;">
                            <canvas id="orders"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('template/be/assets/extensions/chart.js/chart.umd.js') }}"></script>
    <script>
        const ctxBar = document.getElementById('orders').getContext('2d');

        const myBar = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ],
                datasets: [{
                    label: 'Total Orders',
                    data: Array(12).fill(0),
                    backgroundColor: '#435ebe',
                    borderRadius: 8,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Monthly Orders Statistics'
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

        async function updateData() {
            try {

                const response = await fetch("{{ route('dashboard.orders') }}");

                if (!response.ok) {
                    throw new Error('Failed to fetch data');
                }

                const output = await response.json();

                myBar.data.datasets[0].data = output;
                myBar.update();

            } catch (error) {
                console.error(error);
            }
        }

        // LOAD PERTAMA
        updateData();

        // AUTO REFRESH
        setInterval(updateData, 60000); // 1 menit
    </script>
@endsection
