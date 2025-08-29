@extends('layouts.dashboardSidebar')

@section('title', 'Admin Dashboard')

@section('content')

<!-- Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Total Users Card -->
    <div style="background-color: rgb(166, 192, 97);" class="rounded-lg shadow-xl p-6 transition-all transform hover:scale-105 hover:shadow-2xl hover:opacity-90 cursor-pointer">
        <h2 class="text-xl font-bold text-white">Total Users</h2>
        <p class="text-xl font-semibold mt-2 text-white">{{ $roleCounts->sum() }}</p>
    </div>

    <!-- Total Donations Card -->
    <div style="background-color: rgb(166, 192, 97);" class="rounded-lg shadow-xl p-6 transition-all transform hover:scale-105 hover:shadow-2xl hover:opacity-90 cursor-pointer">

        <h2 class="text-xl font-bold text-white">Total Donations</h2>
        <p class="text-xl font-semibold mt-2 text-white">${{ number_format($totalDonations, 2) }}</p>
    </div>
</div>

<!-- Roles Breakdown -->
<div class="bg-white rounded-lg shadow-lg p-6">
    <h2 class="text-lg font-bold mb-4">Users by Role</h2>
    <ul class="space-y-2">
        @foreach ($roleCounts as $role => $count)
            <li class="flex justify-between items-center border-b pb-2 text-sm md:text-base" style="border-color: rgb(166, 192, 97);">
                <span class="capitalize text-gray-800">{{ $role }}</span>
                <span class="text-gray-600">{{ $count }}</span>
            </li>
        @endforeach
    </ul>
</div>



<!-- Include Montserrat font in your main layout (usually in app.blade.php head) -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Donation Chart Section -->
<div class="bg-[#e5ebcae6] mt-6 p-6 rounded-lg shadow-lg w-full overflow-x-auto">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Donations Over Time</h2>
    <canvas id="donationChart" class="w-full max-w-full sm:max-h-[300px]"></canvas>
</div>

@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const donationData = {
        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
        datasets: [{
            label: 'Donations Received ($)',
            data: [400, 750, 1200, 950, 1500, 1800, 2200],
            backgroundColor: 'rgba(178, 210, 88, 0.35)',       // Fill area under line
            borderColor: 'rgb(166, 192, 97)',                 // Line color
            borderWidth: 2,
            pointBackgroundColor: '#F0EAD2',
            pointBorderColor: 'rgb(136, 159, 72)',
            pointHoverBackgroundColor: 'rgb(136, 159, 72)',
            pointHoverBorderColor: '#F0EAD2',
            fill: true,
            tension: 0.4
        }]
    };

    const donationOptions = {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 1500,
            easing: 'easeOutBounce',
        },
        plugins: {
            legend: {
                display: true,
                labels: {
                    color: '#334155', // Text color for legend
                    font: {
                        size: 14,
                        family: 'Montserrat'
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#475569',
                    font: {
                        size: 12,
                        family: 'Montserrat'
                    }
                },
                grid: {
                    color: 'rgba(166, 192, 97, 0.3)' // Soft green gridlines
                },
                title: {
                    display: true,
                    text: 'Donation Amount ($)',
                    color: '#1e293b',
                    font: {
                        size: 14,
                        weight: 'bold',
                        family: 'Montserrat'
                    }
                }
            },
            x: {
                ticks: {
                    color: '#475569',
                    font: {
                        size: 12,
                        family: 'Montserrat'
                    }
                },
                grid: {
                    display: false // no vertical gridlines
                },
                title: {
                    display: true,
                    text: 'Months',
                    color: '#1e293b',
                    font: {
                        size: 14,
                        weight: 'bold',
                        family: 'Montserrat'
                    }
                }
            }
        }
    };

    const ctx = document.getElementById('donationChart').getContext('2d');
    const donationChart = new Chart(ctx, {
        type: 'line',
        data: donationData,
        options: donationOptions,
    });
</script>

@endsection


