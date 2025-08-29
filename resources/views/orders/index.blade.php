<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor Page - Meals on Wheels</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Montserrat", sans-serif;
      background-color: rgb(237, 243, 221); /* light beige *//* light beige */
    }

    .order-button {
    width: 100%;
    padding: 0.75rem;
    background-color: #adc178;
    color: white;
    border: none;
    border-radius: 0.25rem;
    cursor: pointer;
    transition: transform 0.3s ease, background-color 0.3s ease;
    font-weight: bold;
  }

  .order-button:hover {
    background-color: #9bb26e; /* slightly darker or different shade */
    transform: scale(1.05);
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
</head>
<body>
<body class="flex flex-col min-h-screen">

   @include('layouts.navigation')

<!-- MAIN CONTENT -->
<div style="background-color: rgb(237, 243, 221); /* light beige */; color: #333333; min-height: 100vh; padding: 2rem 0;">
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
    <h1 style="font-size: 1.2rem; font-weight: bold; text-align: center; margin-bottom: 2rem; color: black;">
      Delicious Meals Await
    </h1>

    <!-- Success and Error Messages -->
    @if(session('success'))
      <div style="background-color: #adc178; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        {{ session('success') }}
      </div>
    @elseif(session('error'))
      <div style="background-color: #F44336; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        {{ session('error') }}
      </div>
    @endif

    <div style="display: flex; justify-content: center; margin-bottom: 2rem;">
  <button onclick="showTab('hot')" 
    style="padding: 0.75rem 1.5rem; font-size: 1rem; background-color: #adc178; font-weight: bold; color: white; border: none; border-radius: 0.25rem 0 0 0.25rem; cursor: pointer; transition: all 0.3s ease;"
    onmouseover="this.style.transform='scale(1.05)'; this.style.backgroundColor='#9bb662';"
    onmouseout="this.style.transform='scale(1)'; this.style.backgroundColor='#adc178';">
    Hot Meals
  </button>
  <button onclick="showTab('frozen')" 
    style="padding: 0.75rem 1.5rem; font-size: 1rem; background-color: rgb(136, 159, 72); font-weight: bold; color: white; border: none; border-radius: 0 0.25rem 0.25rem 0; cursor: pointer; transition: all 0.3s ease;"
    onmouseover="this.style.transform='scale(1.05)'; this.style.backgroundColor='#a3bd64';"
    onmouseout="this.style.transform='scale(1)'; this.style.backgroundColor='rgb(136, 159, 72)';">
    Frozen Meals
  </button>
</div>


    <!-- Hot Meals Section -->
    <div id="hotMeals" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
      @foreach($hotMeals as $meal)
      <div class="bg-white rounded-lg overflow-hidden shadow-md transform transition-transform duration-300 hover:scale-105 hover:shadow-xl">
        <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}" style="width: 100%; height: 200px; object-fit: cover;">
        <div style="padding: 1rem;">
          <h3 style="font-size: 1rem; font-weight: bold; margin-bottom: 0.5rem;">{{ $meal->name }}</h3>
          <p style="color: #666; font-size: 1rem; margin-bottom: 1rem;">{{ $meal->description }}</p>
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span style="font-size: 1.1rem; font-weight: bold; color: #adc178;">${{ $meal->price }}</span>
            <span style="background-color: #adc178; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">{{ $meal->quantity }} left</span>
          </div>
          <div style="margin-bottom: 1rem;">
            <h4 style="font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem;">Partner Info:</h4>
            <p>{{ $meal->partner->name }}</p>
            <p>{{ $meal->partner->location }}</p>
            <p>{{ $meal->partner->schedule }}</p>
          </div>
          <form action="{{ route('order.place', $meal->id) }}" method="POST">
            @csrf
            <input type="number" name="quantity" style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; background-color: rgb(237, 243, 221); color: black; border: 1px solid #ccc; border-radius: 0.25rem;" value="1" min="1" max="{{ $meal->quantity }}" required>
            <button type="submit" class="order-button"> Order Now </button>
          </form>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Frozen Meals Section -->
    <div id="frozenMeals" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
      @foreach($frozenMeals as $meal)
       <div class="bg-white rounded-lg overflow-hidden shadow-md transform transition-transform duration-300 hover:scale-105 hover:shadow-xl">
        <img src="{{ asset('storage/' . $meal->image) }}" alt="{{ $meal->name }}" style="width: 100%; height: 200px; object-fit: cover;">
        <div style="padding: 1rem;">
          <h3 style="font-size: 1rem; font-weight: bold; margin-bottom: 0.5rem;">{{ $meal->name }}</h3>
          <p style="color: #666; font-size: 1rem; margin-bottom: 1rem;">{{ $meal->description }}</p>
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span style="font-size: 1.1rem; font-weight: bold; color: #adc178;">${{ $meal->price }}</span>
            <span style="background-color: #adc178; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">{{ $meal->quantity }} left</span>
          </div>
          <div style="margin-bottom: 1rem;">
            <h4 style="font-weight: bold; margin-bottom: 0.5rem;">Partner Info:</h4>
            <p>{{ $meal->partner->name }}</p>
            <p>{{ $meal->partner->location }}</p>
            <p>{{ $meal->partner->schedule }}</p>
          </div>
          <form action="{{ route('order.place', $meal->id) }}" method="POST">
            @csrf
            <input type="number" name="quantity" style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; background-color: rgb(237, 243, 221); color: black; border: 1px solid #ccc; border-radius: 0.25rem;" value="1" min="1" max="{{ $meal->quantity }}" required>
            <button type="submit" class="order-button"> Order Now </button>
          </form>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

    <!-- JS SCRIPTS -->
  <script>
  // Modal functionality
  function openModal() {
    document.getElementById('donateModal').classList.remove('hidden');
    document.getElementById('donateModal').classList.add('flex');
  }

  function closeModal() {
    document.getElementById('donateModal').classList.add('hidden');
  }

  function showTab(tab) {
  const hotSection = document.getElementById('hotMeals');
  const frozenSection = document.getElementById('frozenMeals');

  if (tab === 'hot') {
    hotSection.style.display = 'grid';
    frozenSection.style.display = 'none';
  } else {
    hotSection.style.display = 'none';
    frozenSection.style.display = 'grid';
  }
}

document.addEventListener('DOMContentLoaded', () => {
  showTab('hot'); // show hot by default
});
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



