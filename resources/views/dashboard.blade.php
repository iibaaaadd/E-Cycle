@extends('layouts.app')

@section('content')
    <div id="main">
        <div class="page-heading">
            <h3>Dashboard</h3>
        </div>
        <div class="page-content">
            <section class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon purple">
                                                <i class="iconly-boldShow"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Pendaftar</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon blue">
                                                <i class="iconly-boldProfile"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Belum Review</h6>
                                            <h6 class="font-extrabold mb-0">{{ $pendingCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon green">
                                                <i class="iconly-boldAdd-User"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Diterima</h6>
                                            <h6 class="font-extrabold mb-0">{{ $acceptedCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon red">
                                                <i class="iconly-boldBookmark"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Ditolak</h6>
                                            <h6 class="font-extrabold mb-0">{{ $rejectedCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Kolom utama -->
                        <div class="col-lg-8 col-md-12">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <h4 class="mb-0">Sampah Pertahun</h4>
                                        <select id="filter-bar-year" class="form-select w-auto">
                                            @foreach (range(2024, 2019) as $year)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <canvas id="chart-pemilahan"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom samping -->
                        <div class="col-lg-4 col-md-6 col-sm-12 mt-3 mt-lg-0">
                            <div class="card h-100">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <h4 class="mb-0">Sampah Perkilo</h4>
                                        <select id="filter-donut-year" class="form-select w-auto">
                                            @foreach (range(2024, 2019) as $year)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <canvas id="chart-visitors-profile"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const barChartDataByYear = @json($barChartDataByYear); 
                            const donutChartData = @json($donutChartData); 
                            const jenisSampah = @json($jenisSampah); 

                            const defaultBarYear = Object.keys(barChartDataByYear)[0] || new Date().getFullYear();
                            const defaultDonutYear = Object.keys(donutChartData)[0] || new Date().getFullYear();

                            // Inisialisasi Bar Chart
                            const ctxBar = document.getElementById('chart-pemilahan').getContext('2d');
                            const barChart = new Chart(ctxBar, {
                                type: 'bar',
                                data: {
                                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
                                        'Dec'
                                    ],
                                    datasets: [{
                                        label: 'Total Sampah',
                                        data: barChartDataByYear[defaultBarYear] || Array(12).fill(0),
                                        backgroundColor: '#428a58',
                                        borderColor: 'rgba(75, 192, 192, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });

                            // Update Bar Chart saat tahun berubah
                            document.getElementById('filter-bar-year').addEventListener('change', function() {
                                const selectedYear = this.value;
                                barChart.data.datasets[0].data = barChartDataByYear[selectedYear] || Array(12).fill(0);
                                barChart.update();
                            });

                            // Inisialisasi Donut Chart
                            const ctxDonut = document.getElementById('chart-visitors-profile').getContext('2d');
                            const donutChart = new Chart(ctxDonut, {
                                type: 'doughnut',
                                data: {
                                    labels: Object.keys(donutChartData[defaultDonutYear] || {}).map(id => jenisSampah[id] ||
                                        `Jenis ${id}`),
                                    datasets: [{
                                        label: 'Total Sampah Per Jenis',
                                        data: Object.values(donutChartData[defaultDonutYear] || {}),
                                        backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#4bc0c0'],
                                        borderColor: '#fff',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    plugins: {
                                        legend: {
                                            display: true,
                                            position: 'bottom',
                                            labels: {
                                                usePointStyle: true, 
                                                pointStyle: 'circle'
                                            }
                                        }
                                    },
                                    responsive: true
                                }
                            });

                            // Update Donut Chart saat tahun berubah
                            document.getElementById('filter-donut-year').addEventListener('change', function() {
                                const selectedYear = this.value;
                                donutChart.data.labels = Object.keys(donutChartData[selectedYear] || {}).map(id =>
                                    jenisSampah[id] || `Jenis ${id}`);
                                donutChart.data.datasets[0].data = Object.values(donutChartData[selectedYear] || {});
                                donutChart.update();
                            });
                        });
                    </script>
                </div>
            </section>
        </div>

        <footer>
            <div class="footer clearfix mt-5 text-muted">
                <div class="float-start">
                    <p>2024 &copy; E-Cycle</p>
                </div>
                
            </div>
        </footer>
    </div>
@endsection
