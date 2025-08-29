@extends('layouts.dashboardSidebar')

@section('content')
    <!-- Donation Content -->
    <div class="container mx-auto p-6">

<!-- Total Donations Card -->
<div class="rounded-lg shadow-xl p-6 mb-6 bg-[rgb(166,192,97)] transition-all transform hover:scale-105 hover:shadow-2xl hover:opacity-90 cursor-pointer">
    <h2 class="text-xl font-bold text-white">Total Donations</h2>
    <p class="text-xl font-semibold mt-2 text-white">${{ number_format($totalDonations, 2) }}</p>
</div>


        <!-- Donations Table -->
        <div class="bg-white rounded-lg shadow-lg p-6 overflow-x-auto">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Recent Donations</h2>
            <table class="min-w-full table-auto">
                <thead style="background-color: rgb(196, 223, 126);">
    <tr>
        <th class="py-2 px-4 border-b text-left text-black-700">Donor Name</th>
        <th class="py-2 px-4 border-b text-left text-black-700">Amount</th>
        <th class="py-2 px-4 border-b text-left text-black-700">Donation Date</th>
    </tr>
</thead>
               <tbody>
    @foreach($donations as $donation)
        <tr class="hover:bg-gray-100 transition-all">
            <td class="py-2 px-4 border-b text-gray-700" style="border-color: rgb(166, 192, 97);">
                {{ $donation->name }}
            </td>
            <td class="py-2 px-4 border-b text-gray-700" style="border-color: rgb(166, 192, 97);">
                ${{ number_format($donation->amount, 2) }}
            </td>
            <td class="py-2 px-4 border-b text-gray-700" style="border-color: rgb(166, 192, 97);">
                {{ $donation->donated_at->format('M d, Y') }}
            </td>
        </tr>
    @endforeach
</tbody>

            </table>
        </div>
    </div>
@endsection
