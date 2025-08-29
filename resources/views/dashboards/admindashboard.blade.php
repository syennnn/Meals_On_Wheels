
<x-app-layout>
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 2rem; margin-bottom: 3rem;">
                <div style="flex: 1; min-width: 220px; background-color: rgba(255,255,255,0.1); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.2); text-align: center;">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #FFD700;">{{ $totalOrders }}</h2>
                    <p>Total Orders</p>
                </div>
                <div style="flex: 1; min-width: 220px; background-color: rgba(255,255,255,0.1); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.2); text-align: center;">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #FFD700;">{{ $totalUsers }}</h2>
                    <p>Total Users</p>
                </div>
                <div style="flex: 1; min-width: 220px; background-color: rgba(255,255,255,0.1); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.2); text-align: center;">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #FFD700;">{{ $totalMeals }}</h2>
                    <p>Total Meals</p>
                </div>
                <div style="flex: 1; min-width: 220px; background-color: rgba(255,255,255,0.1); color: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.2); text-align: center;">
                    <h2 style="font-size: 2rem; font-weight: 700; color: #FFD700;">{{ $totalPartners }}</h2>
                    <p>Total Partners</p>
                </div>
            </div>

            <h2 style="color: #FFD700; font-size: 2rem; font-weight: bold; margin-bottom: 1rem;">Recent Orders</h2>

            @if ($orders->isEmpty())
                <p style="color:white; text-align:center;">No orders found.</p>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    @foreach ($orders as $order)
                        <div style="background-color: rgba(255, 255, 255, 0.08); border-radius: 1rem; overflow: hidden; padding: 1.5rem; color: white; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
                            <h3 style="font-size: 1.25rem; font-weight: 600; color: #FFD700; margin-bottom: 0.5rem;">{{ $order->meal->name ?? 'N/A' }}</h3>
                            <p><strong>User:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                            <p><strong>Phone:</strong> {{ $order->user_phone ?? 'N/A' }}</p>
                            <p><strong>Status:</strong> 
                                <span style="padding: 0.25rem 0.75rem; border-radius: 1rem;
                                    @if($order->status == 'Pending') background-color: #FFD700; color: #032E8A;
                                    @elseif($order->status == 'Delivered') background-color: #4CAF50; color: #fff;
                                    @else background-color: #3498db; color: #fff;
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </p>
                            <p><strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

        <!--footer-->

    <footer style="background-color: #0D1B2A; color: #ffffff; padding: 2rem 0; text-align: center;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                <p style="margin-bottom: 1rem;">&copy; 2024 Meals on Wheels Admin Panel. All rights reserved.</p>
                <div>
                    <a href="/admin/settings" style="color: #FFD700; text-decoration: none; margin: 0 1rem;" onmouseover="this.style.color='#FFA500'" onmouseout="this.style.color='#FFD700'">Settings</a>
                    <a href="/logout" style="color: #FFD700; text-decoration: none; margin: 0 1rem;" onmouseover="this.style.color='#FFA500'" onmouseout="this.style.color='#FFD700'">Logout</a>
                </div>
            </div>
        </div>
    </footer>
</x-app-layout>
