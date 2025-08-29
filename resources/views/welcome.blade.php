<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MerryMeal | Meals on Wheels</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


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

    .donate button {
    background-color: #adc178;
    color: white;
    font-weight: 600;
    margin-top: 30px;
    padding: 1.10rem 1.5rem;
    border-radius: 9999px;
    transition: background-color 0.3s ease, transform 0.3s ease;
    display: inline-block;
    text-align: center;
    text-decoration: none;
    font-size: 1.1rem;
    line-height: 20px;
}

.donate button:hover {
    background-color: #9bb26e;
    transform: scale(1.05);
}

.register-btn {
    background-color: #adc178;
    color: white;
    font-weight: 600;
    padding: 0.75rem 2rem;
    border-radius: 9999px;
    transition: background-color 0.3s ease, transform 0.3s ease;
    display: inline-block;
    text-align: center;
    text-decoration: none;
    font-size: 1.1rem;
}

.register-btn:hover {
    background-color: #9bb26e;
    transform: scale(1.05);
}

  .community-icon {
  width: 90px;
  height: 90px;
  object-fit: contain;
  padding: 12px;
  background-color: #fffef3;
  border-radius: 20px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
  margin: 0 auto 1rem auto;
  display: block;
}
.about-box {
  max-width: 60%; /* adjust as needed */
  margin-left: auto;
  margin-right: auto;
  border-radius: 20px; 
  padding: 2rem;
   margin-top: 3rem; /* This adds space from the hero section */
}
.slideshow {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin: 35px auto;
    padding: 10px;
    max-width: 1100px;
    margin-bottom: 10px; /* Reduce space below the slideshow */
}

.slideshow .carousel-container {
    flex: 1 1 32%;
    max-width: 32%;
}

.carousel-inner {
    border-radius: 10px;
    overflow: hidden;
}

.carousel-inner .carousel-item {
    height: 320px;
}

.carousel-inner img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 6px;
}

.carousel-caption {
    background-color: rgba(88, 110, 26, 0.7);
    padding: 6px 10px;
    border-radius: 8px;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    position: absolute;
    width: 85%;
    text-align: center;
    color: #fff;
}

.carousel-caption h3 {
    font-size: 0.95rem;
    font-weight: 600;
    margin: 0;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 24px;
    height: 24px;
}

/* Responsive behavior */
@media (max-width: 992px) {
    .slideshow {
        flex-direction: column;
        gap: 20px;
    }

    .slideshow .carousel-container {
        max-width: 100%;
        flex: 1 1 100%;
    }

    .carousel-inner .carousel-item {
        height: 240px;
    }

    .carousel-inner img {
        height: 180px;
    }

    .carousel-caption h3 {
        font-size: 0.9rem;
    }
}
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
.hero {
  position: relative;
  background-image: url('/images/home.png'); /* ✅ semicolon added */
  background-size: cover;
  background-position: fixed;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 3rem; /* Adjust the space as needed */
}

.hero-overlay {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 700px;
  padding: 2rem;
  background: rgba(255, 255, 255, 0.7);
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
   margin-top: 6rem;
  
}

.hero-overlay h1 {
  font-weight: bold;
  font-size: 1.5rem;
}


a {
  text-decoration: none;
  color: #333;
}

  </style>

</head>


<body>
  @include('layouts.navigation')

 
  <!-- BODY -->
  <div class="site-body text-[black]">
  <!-- HERO -->
<section class="hero">
  <div class="hero-overlay">
    <h1>Compassion on Wheels<br> Hot Noon Meals That Nourish </h1> <br>
    <p>
      MerryMeal delivers hot, nutritious noon meals to homebound seniors and individuals who are unable to cook for themselves. Join us in spreading warmth, health, and care through every delivery.
    </p>
  </div>
</section>
</div>


<!-- ABOUT US -->
<section class="about-box bg-white py-10 px-6 text-center mx-auto">
  <h2 class="text-2xl font-bold mb-4">About MerryMeal</h2> 
  <p class="text-[black] text-lg">
    MerryMeal is a charitable organization under the Meals on Wheels initiative. We provide nutritious meals to elderly and disabled individuals who are unable to cook for themselves. Our mission is to ensure no one is left hungry or isolated.
  </p>
  <div class="space-x-4 donate">
    <button type="button" onclick="window.location.href='{{ route('donor.index') }}';">Donate</button>
  </div>
</section>

 <div class="slideshow">
    <!-- Hot Meals Carousel -->
    <div class="carousel-container">
      <div id="hotMealsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="images/Beef Stew with Potatoes.png" class="d-block w-100" alt="Hot Meal 1">
            <div class="carousel-caption">
              <h3>Beef Stew with Potatoes</h3>
              
            </div>
          </div>
          <div class="carousel-item">
            <img src="images/Grilled Chicken with Rice.png" class="d-block w-100" alt="Hot Meal 2">
            <div class="carousel-caption">
              <h3>Grilled Chicken with Rice</h3>
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Spaghetti Bolognese.jpg" class="d-block w-100" alt="Hot Meal 3">
            <div class="carousel-caption">
              <h3>Spaghetti Bolognese</h3>
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Vegetarian Chili.png" class="d-block w-100" alt="Hot Meal 4">
            <div class="carousel-caption">
              <h3>Vegetarian Chili</h3>
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Stuffed Bell Peppers.png" class="d-block w-100" alt="Hot Meal 5">
            <div class="carousel-caption">
              <h3>Stuffed Bell Peppers</h3>
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Butter Chicken with Naan.jpg" class="d-block w-100" alt="Hot Meal 6">
            <div class="carousel-caption">
              <h3>Butter Chicken with Naan</h3>
            </div>
          </div>

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#hotMealsCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hotMealsCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>
    </div>

    <!-- Frozen Meals Carousel -->
    <div class="carousel-container">
      <div id="frozenMealsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="images/beef-lasagna-square.png" class="d-block w-100" alt="Frozen Meal 1">
            <div class="carousel-caption">
              <h3>Beef Lasagna</h3>
             
            </div>
          </div>
          <div class="carousel-item">
            <img src="images/Turkey & Gravy with Mashed Potatoes.jpg" class="d-block w-100" alt="Frozen Meal 2">
            <div class="carousel-caption">
              <h3>Turkey & Mashed Potatoes</h3>
              
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Vegetable Stir-Fry with Brown Rice.jpg" class="d-block w-100" alt="Frozen Meal 3">
            <div class="carousel-caption">
              <h3>Stir-Fry Veggies & Rice</h3>
              
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/Baked Ziti with Turkey.png" class="d-block w-100" alt="Frozen Meal 4">
            <div class="carousel-caption">
              <h3>Baked Ziti with Turkey</h3>
              
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/mushroom-and-pea-risotto-2.1.jpg" class="d-block w-100" alt="Frozen Meal 5">
            <div class="carousel-caption">
              <h3>Mushroom & Pea Risotto</h3>
              
            </div>
          </div>

          <div class="carousel-item">
            <img src="images/PlateBeefShepherdsPie.png" class="d-block w-100" alt="Frozen Meal 6">
            <div class="carousel-caption">
              <h3>Shepherd's Pie</h3>
              
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#frozenMealsCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#frozenMealsCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>
    </div>

  <div class="carousel-container">
  <div id="frozenMealsCarousel3" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images/Lemon Chicken with Couscous.png" class="d-block w-100" alt="Frozen Meal 1">
        <div class="carousel-caption">
          <h3>Lemon Chicken with Couscous</h3>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/Tomato Basil Pasta1.png" class="d-block w-100" alt="Frozen Meal 2">
        <div class="carousel-caption">
          <h3>Tomato Basil Pasta</h3>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/Ricotta-Stuffed-Shells.png" class="d-block w-100" alt="Frozen Meal 3">
        <div class="carousel-caption">
          <h3>Stuffed Pasta Shells</h3>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/BBQ Turkey & Sweet Potato.png" class="d-block w-100" alt="Frozen Meal 4">
        <div class="carousel-caption">
          <h3>BBQ Turkey & Sweet Potato</h3>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/healthy-beef-stroganoff-sq-32.png" class="d-block w-100" alt="Frozen Meal 5">
        <div class="carousel-caption">
          <h3>Beef Stroganoff</h3>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images/CabbageBeanSoup-2.png" class="d-block w-100" alt="Frozen Meal 6">
        <div class="carousel-caption">
          <h3>Cabbage Bean Stew</h3>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#frozenMealsCarousel3" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#frozenMealsCarousel3" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>
</div>
  </div>

<!-- WHO WE SERVE -->
<section class="bg-[rgb(237, 243, 221)] pt-4 py-10 px-6">
  <h2 class="text-3xl font-bold text-center mb-10">Our Community</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto text-center">
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
      <img src="images/members.png" alt="Members Icon" class="community-icon">
      <h3 class="text-xl font-semibold">Members</h3>
      <p class="text-sm mt-2">Elderly and disabled individuals needing care.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
     <img src="images/volunteers.png" alt="Members Icon" class="community-icon">
      <h3 class="text-xl font-semibold">Volunteers</h3>
      <p class="text-sm mt-2">Deliver meals and hope to doorsteps.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
     <img src="images/donors.png" alt="Members Icon" class="community-icon">
      <h3 class="text-xl font-semibold">Donors</h3>
      <p class="text-sm mt-2">Financial supporters who make it possible.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
      <img src="images/partner.png" alt="Partners Icon" class="community-icon">
      <h3 class="text-xl font-semibold">Partners</h3>
      <p class="text-sm mt-2">Kitchen and logistics collaborators nationwide.</p>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="bg-[rgb(237, 243, 221)] py-10 px-6 text-center">
  <h2 class="text-3xl font-bold mb-12">How It Works</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 max-w-6xl mx-auto">
    <div>
      <div class="text-5xl text-[#4a7c59] mb-4">📝</div>
      <h4 class="font-bold mb-2">Register</h4>
      <p class="text-1sm">Sign up as a member, caregiver, volunteer or donor.</p>
    </div>
    <div>
      <div class="text-5xl text-[#4a7c59] mb-4">📋</div>
      <h4 class="font-bold mb-2">Plan</h4>
      <p class="text-1sm">Meals are designed based on dietary needs.</p>
    </div>
    <div>
      <div class="text-5xl text-[#4a7c59] mb-4">🍽</div>
      <h4 class="font-bold mb-2">Cook</h4>
      <p class="text-1sm">Kitchens prepare fresh or frozen meals daily.</p>
    </div>
    <div>
      <div class="text-5xl text-[#4a7c59] mb-4">🚚</div>
      <h4 class="font-bold mb-2">Deliver</h4>
      <p class="text-1sm">Partners and riders ensure meals reach homes on time.</p>
    </div>
  </div>
</section>

<!-- IMPACT STATS -->
<section class="bg-[rgb(237, 243, 221)] py-10 px-6 text-center">
  <h2 class="text-3xl font-bold mb-10">Our Impact</h2>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-10 max-w-5xl mx-auto">
    <div>
      <div id="mealsCounter" class="text-3xl font-bold text-[black]">0</div>
      <p class="text-1sm mt-2">Meals Delivered</p>
    </div>
    <div>
      <div id="volunteersCounter" class="text-3xl font-bold text-[black]">0</div>
      <p class="text-1sm mt-2">Active Volunteers</p>
    </div>
    <div>
      <div id="donorsCounter" class="text-3xl font-bold text-[black]">0</div>
      <p class="text-1sm mt-2">Donors Nationwide</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="bg-[rgb(237, 243, 221)] text-black text-center py-10 px-6">
  <h2 class="text-2xl font-bold mb-4">Be a Part of MerryMeal</h2>
  <p class="mb-6 text-lg">Together we can bring care and nourishment to every doorstep.</p>
 <a href="{{ route('register') }}" class="register-btn">Register Now</a>

  
</section>

   <!-- FOOTER -->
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

  <!-- CountUp Stats Script -->
  <script>
    window.addEventListener('load', () => {
      const countUp1 = new countUp.CountUp('mealsCounter', 5230);
      const countUp2 = new countUp.CountUp('volunteersCounter', 158);
      const countUp3 = new countUp.CountUp('donorsCounter', 67);
      countUp1.start();
      countUp2.start();
      countUp3.start();
    });
  </script>
</body>
</html>