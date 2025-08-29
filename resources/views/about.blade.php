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
      text-align: center;
    }
    .footer-link {
      display: block;
      color: black;
      margin: 0.3rem 0;
      transition: color 0.3s ease;
      text-decoration: none;
      text-align: center;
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
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      text-align: justify;
      font-family: "Montserrat", sans-serif;
    }

    main {
      background-color: rgb(237, 243, 221);
    }

    .card {
  backdrop-filter: blur(8px);
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  background-color: white;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}


    .section,
    .section.reverse {
      padding: 20px 10px;
      max-width: 1000px;
      margin: auto;
    }

    .section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 2px;
      flex-wrap: wrap;
    }

    .section:last-of-type {
      margin-bottom: 0;
    }

    .section.reverse {
      flex-direction: row-reverse;
    }

    .section .image {
      width: 43%;
      height: 250px;
      object-fit: cover;
      border-radius: 10px;
    }

    .section .text {
      width: 55%;
    }

    .section h3 {
      color: rgb(0, 0, 0);
      margin-bottom: 10px;
      line-height: 1.6;
      font-weight: bold;
    }

    .section p {
      color: rgb(0, 0, 0);
      line-height: 1.7;
    }

    @media (max-width: 768px) {
      .section {
        flex-direction: column;
        text-align: center;
      }

      .section.reverse {
        flex-direction: column;
      }

      .section .image,
      .section .text {
        width: 100%;
      }

      .section .image {
        margin-bottom: 20px;
      }
    }

    .card {
      backdrop-filter: blur(8px);
      padding: 50px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      background-color: white;
    }

    .section,
    .card {
      position: relative;
      z-index: 2;
    }
  </style>

  <body>
     @include('layouts.navigation')
  </div>
    <main>
      <div class="section" data-aos="fade-up">
        <div class="card">
          <img class="image" src="{{ asset('images/image.png') }}" alt="" />
          <div class="text">
            <h3>About Merry Meal</h3>
            <p>
              MerryMeal is a charitable organization focused on nourishing lives, one meal at a time. Through our
              “Meals on Wheels” program, we prepare and deliver hot, nutritious noon meals to adults who are unable to
              cook for themselves due to age, illness, or disability. Operating nationwide, we serve individuals
              Monday through Friday, with frozen meals available for weekends in remote areas. With the support of
              food service partners and selfless volunteers, we ensure that every meal reaches those who need it
              most—quickly, safely, and with compassion.
            </p>
          </div>
        </div>
      </div>

      <div class="section reverse" data-aos="fade-in">
  <div class="card">
    <img class="image" src="{{ asset('images/1.png') }}" alt="" />
    <div class="text">
      <h3>Who We Are</h3>
      <p>
        We are a committed team of caregivers, coordinators, nutritionists, and volunteers united by a simple
        belief: everyone deserves a warm meal and human connection. Backed by Unity One Solutions’ technological
        expertise and powered by a national network of food service providers, MerryMeal ensures no one is left
        behind. We collaborate with local communities to reach people where they are, delivering not just food—but
        dignity, comfort, and care.
      </p>
    </div>
  </div>
</div>


      <div class="section" data-aos="fade-in">
        <div class="card">
          <img class="image" src="{{ asset('images/3.png') }}" alt="" />
          <div class="text">
            <h3>Our Mission</h3>
            <p>
              Our mission is to promote independence, health, and dignity by providing reliable access to balanced,
              hot meals for homebound individuals. By leveraging technology, partnerships, and community support, we
              aim to reduce hunger, combat isolation, and support better living for those who need it most.
            </p>
          </div>
        </div>
      </div>

      <div class="section reverse" data-aos="fade-in">
  <div class="card">
    <img class="image" src="images/2.png" alt="" />
    <div class="text">
      <h3>Why MerryMeal Matters</h3>
      <p>
        MerryMeal addresses a critical gap in society: access to proper nutrition for vulnerable adults. Many of our
        members face daily challenges due to limited mobility, chronic illness, or aging. For them, MerryMeal is more
        than just a service—it’s a lifeline. With every delivery, we restore hope, ensure wellness, and remind people
        they are seen, valued, and cared for. In a world where time is scarce and needs are growing, MerryMeal is
        making every moment and every meal count.
      </p>
    </div>
  </div>
</div>


      <div class="section" data-aos="fade-in">
        <div class="card">
          <div class="text" style="width: 55%">
            <h3>Contact Us</h3>
            <p>Got questions, feedback, or just want to say hi? We’d love to hear from you!</p>
            <p>📧 Email: hello@merrymeal.com</p>
            <p>📞 Call: 1-800-555-MEAL</p>
            <p>📍 Visit: 123 Joyful Lane, Flavor Town, USA</p>
          </div>
          <iframe class="image"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.0193761022134!2d-122.41941528468125!3d37.774929279759084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c2f9e1b87%3A0xa0f0f9c1c28d9f2e!2s123%20Joyful%20Ln%2C%20Flavor%20Town%2C%20USA!5e0!3m2!1sen!2s!4v1718020000000"
            width="43%" height="250" style="border: 0; border-radius: 10px" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 800,
        once: true,
        easing: "ease-out-cubic",
        offset: 120,
      });

      const toggleBtn = document.getElementById("menu-toggle");
      const navLinks = document.getElementById("nav-links");

      if (toggleBtn && navLinks) {
        toggleBtn.addEventListener("click", () => {
          navLinks.classList.toggle("show");
          toggleBtn.innerHTML = navLinks.classList.contains("show")
            ? "&times;"
            : "&#9776;";
        });

        document.querySelectorAll(".nav-links a").forEach((link) => {
          link.addEventListener("click", () => {
            navLinks.classList.remove("show");
            toggleBtn.innerHTML = "&#9776;";
          });
        });
      }
    </script>
  </body>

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
</body>
</html>