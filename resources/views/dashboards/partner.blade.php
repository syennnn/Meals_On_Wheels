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

    .meal-button {
    background-color: #adc178;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 0.25rem;
    cursor: pointer;
    font-weight: bold;
    transition: transform 0.3s, background-color 0.3s;
  }

  .meal-button:hover {
    background-color: #9cb06d; /* slightly darker green on hover */
    transform: scale(1.05); /* subtle zoom */
  }

  .custom-btn {
  background-color: #adc178;
  color: white;
  font-weight: bold;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 0.25rem;
  text-decoration: none;
  display: inline-block;
  margin-bottom: 0.5rem;
  cursor: pointer;
  transition: transform 0.2s ease, background-color 0.2s ease;
  font-size: 0.8rem;
  line-height: 1.2;
  width: 80px; /* force both buttons to same width */
  text-align: center; /* center the text */
}


.custom-btn:hover {
  background-color: #9bb468;
  transform: scale(1.05);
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
<div style="background-color: rgb(237, 243, 221); color: #ffffff; min-height: 100vh; padding: 2rem;  font-family: Montserrat, sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="font-size: 1.2rem; font-weight: bold; margin-bottom: 2rem; color: black;">Partner Dashboard</h1>

        <!-- Success Messages -->
        @if(session('success'))
            <div style="background-color: #adc178; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">{{ session('success') }}</div>
        @endif

        <!-- Add or Edit Meal Form -->
        <div style="background-color: white; border-radius: 0.5rem; padding: 2rem; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: black;">{{ isset($meal) ? 'Edit Meal' : 'Add Meal' }}</h2>
            <form action="{{ isset($meal) ? route('partner.meals.update', $meal->id) : route('partner.meals.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($meal))
                    @method('PUT')
                @endif
                <div style="margin-bottom: 1rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; color: black;">Meal Name</label>
                    <input type="text" name="name" id="name" value="{{ $meal->name ?? '' }}" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; color: black; border:1px solid grey;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label for="type" style="display: block;  color: black; margin-bottom: 0.5rem;">Meal Type</label>
                    <select name="type" id="type" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">
                        <option value="hot" {{ (isset($meal) && $meal->type === 'hot') ? 'selected' : '' }}>Hot</option>
                        <option value="frozen" {{ (isset($meal) && $meal->type === 'frozen') ? 'selected' : '' }}>Frozen</option>
                    </select>
                </div>
                <div style="margin-bottom: 1rem; ">
                    <label for="description" style="display: block;  color: black; margin-bottom: 0.5rem;">Description</label>
                    <textarea name="description" id="description" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">{{ $meal->description ?? '' }}</textarea>
                </div>
                <div style="margin-bottom: 1rem; ">
                    <label for="quantity" style="display: block;  color: black; margin-bottom: 0.5rem;">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="{{ $meal->quantity ?? '' }}" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem;border:1px solid grey; color: black;">
                </div>
                <div style="margin-bottom: 1rem; ">
                    <label for="available_from" style="display: block;  color: black; margin-bottom: 0.5rem;">Available From</label>
                    <input type="datetime-local" name="available_from" id="available_from" value="{{ isset($meal) ? date('Y-m-d\TH:i', strtotime($meal->available_from)) : '' }}" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label for="available_until" style="display: block;  color: black; margin-bottom: 0.5rem;">Available Until</label>
                    <input type="datetime-local" name="available_until" id="available_until" value="{{ isset($meal) ? date('Y-m-d\TH:i', strtotime($meal->available_until)) : '' }}" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label for="price" style="display: block;  color: black; margin-bottom: 0.5rem;">Price</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ $meal->price ?? '' }}" required style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">
                </div>

                <!-- Image Upload Field -->
                <div style="margin-bottom: 1rem;">
                    <label for="image" style="display: block; color: black; margin-bottom: 0.5rem;">Meal Image</label>
                    <input type="file" name="image" id="image" style="width: 100%; padding: 0.5rem; border-radius: 0.25rem; border:1px solid grey; color: black;">
                    @if(isset($meal) && $meal->image)
                        <div style="margin-top: 0.5rem;">
                            <img src="{{ asset('storage/' . $meal->image) }}" alt="Meal Image" style="max-height: 150px; border-radius: 0.25rem;">
                        </div>
                    @endif
                </div>

               <button type="submit" class="meal-button">
  {{ isset($meal) ? 'Update Meal' : 'Add Meal' }}
</button>

            </form>
        </div>

        <!-- List of Meals -->
        <h2 style="font-size: 1.2rem; font-family: Montserrat, sans-serif; font-weight: bold; margin-bottom: 1rem; color: black;"> This is the list of all meals currently available in our kitchen</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; font-size: 1rem; border-collapse: collapse; text-align: left; background-color: rgba(255, 255, 255, 0.1); border-radius: 0.5rem;">
                <thead>
                    <tr style="background-color: #adc178; color: white;  ">
                        <th style="padding: 1rem; text-align: left;">Image</th>
                        <th style="padding: 1rem; text-align: left;">Name</th>
                        <th style="padding: 1rem; text-align: left;">Type</th>
                        <th style="padding: 1rem; text-align: left;">Description</th>
                        <th style="padding: 1rem; text-align: left;">Quantity</th>
                        <th style="padding: 1rem; text-align: left;">Price</th>
                        <th style="padding: 1rem; text-align: left;">Available From</th>
                        <th style="padding: 1rem; text-align: left;">Available Until</th>
                        <th style="padding: 1rem; text-align: left;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meals as $meal)
                        <tr style="border-top: 1px solid rgba(255, 255, 255, 0.1); color: black;">
                            <td style="padding: 1rem;">
                                @if($meal->image)
                                    <img src="{{ asset('storage/' . $meal->image) }}" alt="Meal Image" style="max-height: 50px; border-radius: 0.25rem;">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td style="padding: 1rem;">{{ $meal->name }}</td>
                            <td style="padding: 1rem;">{{ $meal->type }}</td>
                            <td style="padding: 1rem;">{{ $meal->description }}</td>
                            <td style="padding: 1rem;">{{ $meal->quantity }}</td>
                            <td style="padding: 1rem;">${{ $meal->price }}</td>
                            <td style="padding: 1rem;">{{ $meal->available_from }}</td>
                            <td style="padding: 1rem;">{{ $meal->available_until }}</td>
                            <td style="padding: 1rem;">
                               <a href="{{ route('partner.meals.edit', $meal->id) }}" class="custom-btn">Edit</a>
                                <form action="{{ route('partner.meals.destroy', $meal->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                   <button type="submit" class="custom-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
 <!-- Footer Section -->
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
