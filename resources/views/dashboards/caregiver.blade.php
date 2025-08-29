<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MerryMeal | Meals on Wheels</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/countup.js@2.0.7/dist/countUp.umd.js"></script>

    <style>
        body {
      margin: 0;
      font-family: "Montserrat", sans-serif;
      background-color: rgb(237, 243, 221); /* light beige *//* light beige */
    } 

    footer {
    background-color: #adc178; /* light green */ /* darker tone of #adc178 */
    color: #fff;
    
    }

    .footer-heading {
      font-weight: 700;
      font-size: 1.125rem;
      color: black;
      
    }
    .footer-link {
      display: block;
      color: black;
      margin: 0.3rem 0;
      transition: color 0.3s ease;
      text-decoration: none;
  
    }
    .footer-link:hover {
      color: white;
      text-decoration: underline;
    }
    .footer-icon {
      width: 32px;
      height: 32px;
      transition: transform 0.3s;
    }
    .footer-icon:hover {
      transform: scale(1.1);
    }
    .footer-text,
    .footer-copyright {
      text-align: center;
      font-size: 0.875rem;
      color: black;
    }
    </style>
<body>
     @include('layouts.navigation')
    <div style="background: rgb(237, 243, 221); min-height: 100vh; padding: 3rem 0; font-family:  Montserrat, sans-serif;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <h1 style="font-size: 1.2rem; font-weight: bold; text-align: center; margin-bottom: 2rem; color: black;">
                Caregiver Dashboard
            </h1>
            

            @if ($orders->isEmpty())
                <p class="text-center text-xl" style="color:black;">You have no meal orders yet.</p>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                    @foreach ($orders as $order)
                        <div style="background-color: rgb(237, 243, 221); border-radius: 1rem; overflow: hidden; backdrop-filter: blur(10px); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 40px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(0, 0, 0, 0.1)';">
                            <div style="position: relative; height: 200px; overflow: hidden;">
                                @if ($order->meal->image)
                                    <img src="{{ asset('storage/' . $order->meal->image) }}" alt="{{ $order->meal->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; background-color: #adc178; display: flex; justify-content: center; align-items: center; color: #ffffff; font-size: 1.2rem;">No Image Available</div>
                                @endif
                                <div style="position: absolute; top: 10px; right: 10px; background-color: #adc178; color: black; padding: 0.25rem 0.75rem; border-radius: 1rem; font-weight: 600;">
                                    {{ $order->quantity }}
                                </div>
                            </div>
                            <div style="padding: 1.5rem;">
                                <h2 style="font-size: 1rem; font-weight: 700; color: black; margin-bottom: 1rem;">{{ $order->meal->name ?? 'N/A' }}</h2>
                                <p style="color:black; margin-bottom: 0.5rem; font-size: 1rem;"><strong>Status:</strong> 
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 1rem; 
                                        @if($order->status == 'Pending') color:black; font-size: 0.9rem; 
                                        @elseif($order->status == 'Delivered') background-color:#adc178; color: black;
                                        @else background-color: #adc178; color: black;
                                        @endif">
                                        {{ $order->status }}
                                    </span>
                                </p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Pickup:</strong> {{ $order->pickup_location ?? 'N/A' }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Delivery:</strong> {{ $order->delivery_location ?? 'N/A' }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Partner:</strong> {{ $order->partner->name ?? 'N/A' }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>User Phone:</strong> {{ $order->user_phone ?? 'N/A' }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Partner Phone:</strong> {{ $order->partner_phone ?? 'N/A' }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
                                <p style="color:black; font-size: 0.9rem; margin-bottom: 1rem;"><strong>Time:</strong> <span class="local-time" data-utc="{{ $order->created_at->toIso8601String() }}"></span></p>
                                
                                @if($order->status == 'Pending')
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="width: 100%; background-color:rgb(212, 68, 60); color: #ffffff; padding: 0.75rem 1rem; border: none; border-radius: 2rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);" onmouseover="this.style.backgroundColor='#E71D36'" onmouseout="this.style.backgroundColor='#FF4136'">
                                            Cancel Order
                                        </button>
                                    </form>
                                @else
                                    <p style="color: #a0aec0; text-align: center;">Order cannot be cancelled</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <footer class="footer p-8 bg-[#adc178] border-t-4 border-[#adc178] border-b border-gray-100 shadow-md">
      <div class="container mx-auto grid grid-cols-2 sm:grid-cols-4 gap-8 text-center">
        <div>
          <h3 class="footer-heading mb-2">MerryMeal</h3>
          <ul>
            <li><a href="/templates/home.html" class="footer-link">Home</a></li>
            <li><a href="/templates/donate.html" class="footer-link">Donate</a></li>
            <li><a href="/templates/menu.html" class="footer-link">Meal</a></li>
            <li><a href="/templates/contactus.html" class="footer-link">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading mb-2">Legal</h3>
          <ul>
            <li><a href="/accessibility" class="footer-link">Accessibility</a></li>
            <li><a href="/privacy" class="footer-link">Privacy Policy</a></li>
            <li><a href="/terms" class="footer-link">Terms and Conditions</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading mb-2">Help</h3>
          <ul>
            <li><a href="/templates/faq.html" class="footer-link">FAQs</a></li>
            <li><a href="/templates/contactus.html" class="footer-link">Contact Support</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading mb-2">Company</h3>
          <ul>
            <li><a href="/templates/aboutus.html" class="footer-link">About Us</a></li>
          </ul>
        </div>
      </div>

      <div class="mt-8 flex justify-center space-x-6">
        <a href="https://www.instagram.com/"><img src="/images/Instagram.png" alt="Instagram" class="footer-icon"></a>
        <a href="https://www.facebook.com/"><img src="/images/Facebook.png" alt="Facebook" class="footer-icon"></a>
        <a href="https://x.com/"><img src="/images/X.png" alt="X" class="footer-icon"></a>
        <a href="https://www.youtube.com/"><img src="/images/yt.png" alt="YouTube" class="footer-icon"></a>
      </div>

      <div class="footer-text mt-4">
        If you are using a screen reader and are having problems using this website, please call 
        <span class="font-medium">&lt;959 123 456 789&gt;</span> for assistance.
      </div>

      <div class="footer-text mt-2">
        &copy; 2024 MerryMeal. All rights reserved.
      </div>
    </footer>


    <script>
        // Convert UTC time to local time
        document.querySelectorAll('.local-time').forEach(function (element) {
            const utcTime = element.getAttribute('data-utc');
            const localTime = new Date(utcTime).toLocaleString('en-US', {
                timeZone: 'Asia/Yangon', // Specify the desired time zone (Myanmar Time)
                hour12: true,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            });
            element.textContent = localTime;
        });
    </script>

</body>
</html>
