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

    <div style="background-color: rgb(237, 243, 221); color: #ffffff; min-height: 100vh; font-family: Montserrat, sans-serif; padding: 2rem 0;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <h1 style="font-size: 1.2rem; font-weight: bold; text-align: center; margin-bottom: 2rem; color: black;">
                Volunteer Dashboard
            </h1>
            <p style="font-size: 1.25rem; color: black; text-align: center; margin-bottom: 2rem;">Welcome to your dashboard, {{ Auth::user()->name }}!</p>

            <div style="background-color:rgb(233, 233, 233); font-family: Montserrat, sans-serif; border-radius: 0.5rem; padding: 2rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                <h2 style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: black;">All Orders</h2>

                @if ($orders->isEmpty())
                    <p style="text-align: center; color: black;">No orders found.</p>
                @else
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr style="background-color: #adc178; color: black; font-size: 0.9rem;">
                                    <th style="padding: 0.75rem; text-align: left;">Order Number</th>
                                    <th style="padding: 0.75rem; text-align: left;">User</th>
                                    <th style="padding: 0.75rem; text-align: left;">Meal</th>
                                    <th style="padding: 0.75rem; text-align: left;">Status</th>
                                    <th style="padding: 0.75rem; text-align: left;">Pickup Location</th>
                                    <th style="padding: 0.75rem; text-align: left;">Delivery Location</th>
                                    <th style="padding: 0.75rem; text-align: left;">User Phone</th>
                                    <th style="padding: 0.75rem; text-align: left;">Partner Name</th>
                                    <th style="padding: 0.75rem; text-align: left;">Partner Phone</th>
                                    <th style="padding: 0.75rem; text-align: left;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.2); color: black;">
                                        <td style="padding: 0.75rem;">{{ $order->id }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->user->name ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->meal->name ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->status }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->pickup_location ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->delivery_location ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->user_phone ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->partner->name ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">{{ $order->partner_phone ?? 'N/A' }}</td>
                                        <td style="padding: 0.75rem;">
                                            @if ($order->status === 'Pending')
                                                <form action="{{ route('orders.accept', $order->id) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    <button type="submit" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                                        Accept Order
                                                    </button>
                                                </form>
                                            @elseif ($order->status === 'picking_up')
                                                <form action="{{ route('orders.deliverToPartner', $order->id) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    <button type="submit" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                                        Deliver to Partner
                                                    </button>
                                                </form>
                                            @elseif ($order->status === 'delivering')
                                                <form action="{{ route('orders.markDelivered', $order->id) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    <button type="submit" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                                        Mark as Delivered
                                                    </button>
                                                </form>
                                            @else
                                                <button style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; opacity: 0.5; cursor: not-allowed;" disabled>
                                                    Order Delivered
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="10" style="padding: 0.75rem;">
                                            <div id="map-{{ $order->id }}" style="width: 100%; height: 400px; margin-top: 1rem;"></div>
                                            <div style="margin-top: 1rem;">
                                                <button onclick="showPickupDirection({{ $order->id }}, '{{ $order->pickup_location }}')" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer; margin-right: 0.5rem;">
                                                    Show Pickup Direction
                                                </button>
                                                <button onclick="showDeliveryDirection({{ $order->id }}, '{{ $order->delivery_location }}')" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer; margin-right: 0.5rem;">
                                                    Show Delivery Direction
                                                </button>
                                                <button onclick="clearMap({{ $order->id }})" style="background-color: #adc178; color: white; padding: 0.5rem 1rem; border: none; border-radius: 0.25rem; cursor: pointer;">
                                                    Clear Map
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Add Google Maps API Script -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMaps" async defer></script>

    <script>
        const maps = {}; // Store map instances
        const directionsRenderers = {}; // Store DirectionsRenderer instances
        const directionsServices = {}; // Store DirectionsService instances

        // Initialize maps for all orders
        function initMaps() {
            @foreach ($orders as $order)
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            const userLat = position.coords.latitude;
                            const userLng = position.coords.longitude;

                            console.log(`User's Current Location: (${userLat}, ${userLng})`);

                            const map = new google.maps.Map(document.getElementById('map-{{ $order->id }}'), {
                                center: { lat: userLat, lng: userLng },
                                zoom: 14,
                            });

                            const userMarker = new google.maps.Marker({
                                position: { lat: userLat, lng: userLng },
                                map: map,
                                title: 'Your Current Location',
                            });

                            // Store map, DirectionsService, and DirectionsRenderer instances
                            maps[{{ $order->id }}] = map;
                            directionsServices[{{ $order->id }}] = new google.maps.DirectionsService();
                            directionsRenderers[{{ $order->id }}] = new google.maps.DirectionsRenderer({ map: map });
                        },
                        function (error) {
                            console.error('Error fetching geolocation: ', error);
                            alert('Failed to fetch geolocation. Please allow location access in your browser.');
                        }
                    );
                } else {
                    alert('Geolocation is not supported by your browser.');
                }
            @endforeach
        }

        // Show direction to the Pickup Location
        function showPickupDirection(orderId, pickupLocation) {
            const geocoder = new google.maps.Geocoder();
            navigator.geolocation.getCurrentPosition(function (position) {
                const userLatLng = { lat: position.coords.latitude, lng: position.coords.longitude };

                geocoder.geocode({ address: pickupLocation }, function (results, status) {
                    if (status === 'OK') {
                        const destinationLatLng = results[0].geometry.location;
                        const request = {
                            origin: userLatLng,
                            destination: destinationLatLng,
                            travelMode: 'DRIVING',
                        };

                        directionsServices[orderId].route(request, function (response, status) {
                            if (status === 'OK') {
                                directionsRenderers[orderId].setDirections(response);
                            } else {
                                alert('Directions request failed: ' + status);
                            }
                        });
                    } else {
                        alert('Geocoding failed: ' + status);
                    }
                });
            });
        }

        // Show direction to the Delivery Location
        function showDeliveryDirection(orderId, deliveryLocation) {
            const geocoder = new google.maps.Geocoder();
            navigator.geolocation.getCurrentPosition(function (position) {
                const userLatLng = { lat: position.coords.latitude, lng: position.coords.longitude };

                geocoder.geocode({ address: deliveryLocation }, function (results, status) {
                    if (status === 'OK') {
                        const destinationLatLng = results[0].geometry.location;
                        const request = {
                            origin: userLatLng,
                            destination: destinationLatLng,
                            travelMode: 'DRIVING',
                        };

                        directionsServices[orderId].route(request, function (response, status) {
                            if (status === 'OK') {
                                directionsRenderers[orderId].setDirections(response);
                            } else {
                                alert('Directions request failed: ' + status);
                            }
                        });
                    } else {
                        alert('Geocoding failed: ' + status);
                    }
                });
            });
        }

        // Clear map for another round
        function clearMap(orderId) {
            if (directionsRenderers[orderId]) {
                directionsRenderers[orderId].setDirections({ routes: [] }); // Clear directions
            }
            if (maps[orderId]) {
                maps[orderId].setZoom(14); // Reset zoom
                maps[orderId].setCenter({ lat: 13.736717, lng: 100.523186 }); // Example default center
            }
        }
    </script>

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
</body>
</html>