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

    table thead {
    background-color:  #adc178;
    color: white;
    }

    .btn-donate {
  background-color: #adc178;
  padding: 0.75rem 2rem;
  border-radius: 9999px;
  color: white;
  font-weight: 600;
  font-size: 1.125rem;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
.btn-donate:hover {
  background-color: #8fa25d;
  transform: scale(1.05);
}

    #donateModal .modal-content {
    background-color: white;
    border-radius: 1rem;
    padding: 3rem;
    width: 400%;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    #donateModal h2 {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: black;
    }

    .payment-option {
    background-color: #adc178;
    color: #1c1c1c;
    font-weight: 600;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    margin-bottom: 0.75rem;
    display: block;
    transition: all 0.3s ease;
    text-decoration: none;
    }

    .payment-option:hover {
    background-color: #92b04e;
    transform: scale(1.03);
    color: white;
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
<body class="flex flex-col min-h-screen">
   @include('layouts.navigation')
  
  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    <div class="max-w-4xl mx-auto px-4 py-12">
      @if(session('success'))
        <div class="bg-[#adc178] p-4 rounded-lg font-semibold mb-6">
          {{ session('success') }}
        </div>
      @endif

      <div class="overflow-x-auto shadow-xl rounded-xl bg-white">
        <table class="min-w-full table-auto text-left text-gray-700">
          <thead class="bg-[#adc178] text-white">
            <tr>
              <th class="px-6 py-4">#</th>
              <th class="px-6 py-4">Donor Name</th>
              <th class="px-6 py-4">Amount</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4">Time</th>
            </tr>
          </thead>
          <tbody>
            @forelse($donations as $donation)
              <tr class="border-t">
                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">{{ $donation->name }}</td>
                <td class="px-6 py-4 text-black-500">${{ number_format($donation->amount, 2) }}</td>
                <td class="px-6 py-4">{{ $donation->donated_at->format('Y-m-d') }}</td>
                <td class="px-6 py-4">
                  @if($donation->donated_at)
                  {{ $donation->donated_at->timezone('Asia/Yangon')->format('h:i A') }}
                  @else
                  <span class="text-gray-400 italic">No time</span>
                   @endif </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No donations yet!</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="text-center mt-10">
        <button class="btn-donate" onclick="openModal()">Donate Now</button>
      </div>
    </div>
  </main>

  <!-- MODAL -->
<div id="donateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="modal-content relative bg-white p-8 rounded-lg shadow-xl text-center w-[90%] max-w-md">
    
    <!-- ✖ Close Icon in Top Right -->
    <button onclick="closeModal()" 
        style="all: unset; position: absolute; top: 0.0rem; right: 1rem; font-size: 2rem; color: #4b5563; cursor: pointer;"
        onmouseover="this.style.color='#dc2626'" 
        onmouseout="this.style.color='#4b5563'"
        aria-label="Close modal"> × </button>
    <h2 class="text-xl font-bold mb-4 text-black whitespace-nowrap">Choose Payment Method</h2>
    <a href="{{ route('donor.payment', ['method' => 'visacard']) }}" class="payment-option visa-bg">Visa Card</a>
<a href="{{ route('donor.payment', ['method' => 'mastercard']) }}" class="payment-option master-bg">MasterCard</a>
<a href="{{ route('donor.payment', ['method' => 'creditcard']) }}" class="payment-option credit-bg">Credit Card</a>
<a href="{{ route('donor.payment', ['method' => 'bankingcard']) }}" class="payment-option banking-bg">Banking Card</a>
  </div>
</div>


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

  <!-- JS SCRIPTS -->
  <script>
  function openModal() {
    document.getElementById('donateModal').classList.remove('hidden');
    document.getElementById('donateModal').classList.add('flex');
  }

  function closeModal() {
    document.getElementById('donateModal').classList.add('hidden');
  }

  document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('menu-btn');
    const menu = document.querySelector('nav ul');
    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });

    document.querySelectorAll('.local-time').forEach(el => {
  const utc = el.getAttribute('data-utc');
  if (utc) {
    const date = new Date(utc);
    const timeString = date.toLocaleTimeString('en-US', {
      hour: '2-digit',
      minute: '2-digit',
      hour12: true
    });
    el.textContent = timeString;
  }
});


    

    // Show modal on load (optional)
    openModal();

    // ✅ Handle payment selection and redirect
    document.querySelectorAll('.payment-option').forEach(option => {
      option.addEventListener('click', function (e) {
        e.preventDefault(); // prevent immediate navigation
        const href = this.getAttribute('href');

        // Remove previous selection
        document.querySelectorAll('.payment-option').forEach(btn => {
          btn.classList.remove('selected-option');
        });

        // Mark as selected
        this.classList.add('selected-option');

        // ✅ Navigate after short delay (optional for UX)
        setTimeout(() => {
          window.location.href = href;
        }, 200);
      });
    });
  });
</script>


</body>
</html>
