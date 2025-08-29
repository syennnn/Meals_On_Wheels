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
    }

    footer {
      background-color: #adc178;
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

    .footer-text {
      text-align: center;
      font-size: 0.875rem;
      color: black;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgb(237, 243, 221);
      filter: blur(3px);
      z-index: -20;
    }

    .contact-container {
      max-width: 1200px;
      margin: 60px auto;
      padding: 30px;
      background: rgb(197, 215, 148);
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      border-radius: 10px;
    }

    .contact-container h1 {
      text-align: center;
      margin-bottom: 10px;
      color: black;
      font-weight: bold;
      font-size: 1.6rem;
    }

    .contact-container p {
      text-align: center;
      margin-bottom: 30px;
      font-size: 1rem;
    }

    .contact-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: space-between;
    }

    .contact-info, .contact-form {
      flex: 1 1 45%;
      background-color: rgb(237, 243, 221);
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
    }

    .contact-info h2, .contact-form h2 {
      margin-bottom: 20px;
      color: black;
      font-weight: bold;
    }

    .info-item {
      margin-bottom: 15px;
      font-size: 1rem;
      display: flex;
      align-items: center;
    }

    .info-item i {
      margin-right: 10px;
      color: black;
    }

    .contact-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    .contact-form input, .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      font-family: "Montserrat", sans-serif;
    }

    .contact-form button {
      background-color: #adc178;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 9999px;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: bold;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .contact-form button:hover {
      background-color: #9bb26e;
      transform: scale(1.05);
    }

    .container1 {
      margin: 4rem auto;
      padding: 0 2rem;
      max-width: 800px;
    }

    .accordion-item {
      background: #adc178;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .accordion button {
      width: 100%;
      background: rgba(174, 193, 120, 0.64);
      color: #fff;
      text-align: left;
      padding: 1rem;
      font-size: 1.1rem;
      border: none;
      cursor: pointer;
      position: relative;
    }

    .accordion button:hover {
      background-color: #9bb26e;
      transform: scale(1.03);
    }

    .accordion button .icon {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      width: 22px;
      height: 22px;
      border: 1px solid #fff;
      border-radius: 50%;
    }

    .accordion button .icon::before,
    .accordion button .icon::after {
      content: "";
      position: absolute;
      background-color: #fff;
    }

    .accordion button .icon::before {
      width: 10px;
      height: 2px;
      top: 10px;
      left: 6px;
    }

    .accordion button .icon::after {
      width: 2px;
      height: 10px;
      top: 6px;
      left: 10px;
    }

    .accordion button[aria-expanded="true"] .icon::after {
      display: none;
    }

    .accordion-content {
      max-height: 0;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.9);
      color: #333;
      padding: 0 1rem;
      transition: max-height 0.4s ease, padding 0.3s ease;
    }

    .accordion button[aria-expanded="true"] + .accordion-content {
      max-height: 200px;
      padding: 1rem;
    }

    #successMessage {
      opacity: 1;
      transition: opacity 0.5s ease, transform 0.5s ease;
      background-color: #adc178;
      color: white;
      padding: 1rem;
      border-radius: 0.6rem;
      margin-bottom: 1rem;
    }

    #successMessage.hidden {
      opacity: 0;
      transform: translateY(-10px);
      pointer-events: none;
    }

    iframe {
      width: 100%;
      height: 300px;
      border: none;
      border-radius: 0.5rem;
      margin-top: 1rem;
    }

    @media (max-width: 768px) {
      .contact-wrapper {
        flex-direction: column;
      }
      .contact-info, .contact-form {
        flex: 1 1 100%;
      }
    }
  </style>

</head>

<body>

 @include('layouts.navigation')

  <!-- BODY -->
   <div class="contact-container">
        <h1>Contact Us</h1>
        <p> The MerryMeal team is here to help.<br>
            If you have any questions, feedback, or inquiries, feel free to reach out.</p>

        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div class="contact-info">
                <h2>Our Details</h2>
                <div class="info-item"><i class="fas fa-phone"></i> +1 (123) 456-7890</div>
                <div class="info-item"><i class="fas fa-map-marker-alt"></i> 1234 Healthy Lane, Foodville, NY 10001</div>
                <div class="info-item"><i class="fas fa-envelope"></i> support@merrymeal.com</div>
                <div class="info-item"><i class="fas fa-clock"></i> Mon - Sat: 9:00 AM - 8:00 PM</div>
                <iframe src= "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.0767275149815!2d96.12883297387478!3d16.82254928397146!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c195783c572807%3A0xd0668fc37bbad07!2sDiamond%20Condominium!5e0!3m2!1sen!2smm!4v1749621977955!5m2!1sen!2smm" 
                width="500"
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Contact Form -->
           <form class="contact-form" action="#" method="post">
                            <div id="successMessage" class="hidden bg-green-100 border px-4 py-3 rounded mb-2 ">
  Message sent successfully.
</div>

                <h2>Send a Message</h2>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Your full name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>

                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" placeholder="Your subject" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="6" placeholder="Type your message here..." required></textarea>

                <button type="submit">Send Message</button>


            </form>
        </div>
    </div>

     <!-- FAQ Section -->
      <div class="container1">
        <h2>Frequently Asked Questions</h2>
        <div class="accordion">
          <div class="accordion-item">
            <button aria-expanded="false">
              <span class="accordion-title">What is MerryMeal?</span>
              <span class="icon" aria-hidden="true"></span>
            </button>
            <div class="accordion-content">
              <p>
                Merry Meals is a community-based service delivering hot, nutritious meals to individuals unable to prepare food themselves — including the elderly, disabled, and homebound.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button aria-expanded="false">
              <span class="accordion-title">Who is eligible to receive meals?</span>
              <span class="icon" aria-hidden="true"></span>
            </button>
            <div class="accordion-content">
              <p>
                Typically older adults over 60, individuals with chronic illnesses or disabilities, and anyone struggling to shop or cook regularly.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button aria-expanded="false">
              <span class="accordion-title">When are meals delivered and by whom?</span>
              <span class="icon" aria-hidden="true"></span>
            </button>
            <div class="accordion-content">
              <p>Meals are usually delivered Monday–Friday between 10 AM and 2 PM by trained volunteers or staff.</p>
            </div>
          </div>

          <div class="accordion-item">
            <button aria-expanded="false">
              <span class="accordion-title">Can I make a donation to support the service?</span>
              <span class="icon" aria-hidden="true"></span>
            </button>
            <div class="accordion-content">
              <p>Yes! Donations are essential and help cover meal costs and support new outreach efforts.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Accordion Script -->
    <script>
      const items = document.querySelectorAll(".accordion button");

      function toggleAccordion() {
        const expanded = this.getAttribute("aria-expanded") === "true";

        items.forEach((item) => item.setAttribute("aria-expanded", "false"));

        if (!expanded) {
          this.setAttribute("aria-expanded", "true");
        }
      }

      items.forEach((item) => item.addEventListener("click", toggleAccordion));

      const form = document.querySelector('.contact-form');
  const successMessage = document.getElementById('successMessage');

  form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent actual form submission (for demo)

    // Optional: Validate here if needed

    // Show the success message
    successMessage.classList.remove('hidden');

    // Clear the form
    form.reset();

  // Hide message after 10 minutes
setTimeout(() => {
  successMessage.classList.add('hidden');
}, 600000); // 10 minutes = 600,000 milliseconds

  });
  
    </script>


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
