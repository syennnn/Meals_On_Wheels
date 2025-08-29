<x-app-layout>
    <div style="font-family: Montserrat, sans-serif;">
    <div style="background-color: #EDF3DD; " class="py-8 px-6 text-center">
        <h2 class="font-bold text-3xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </div>


  <div class="py-12" style="background-color: #EDF3DD;">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 flex justify-center">
        <div class="w-full max-w-xl space-y-6">
            <div class="p-4 sm:p-8 shadow sm:rounded-lg" style="background-color: white;">
                <div class="">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 shadow sm:rounded-lg" style="background-color: white;">
                <div class="">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 shadow sm:rounded-lg" style="background-color: white;">
                <div class="">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
    <!-- Footer -->
<footer class="footer p-8 bg-[#adc178] border-t-4 border-[#adc178] border-b border-gray-100 shadow-md">
  <div class="container mx-auto grid grid-cols-2 sm:grid-cols-4 gap-8 text-center">
    <div>
      <h3 class="footer-heading mb-2">MerryMeal</h3>
      <ul>
        <li><a href="/home" class="footer-link">Home</a></li>
        <li><a href="/donate" class="footer-link">Donate</a></li>
        <li><a href="/meal" class="footer-link">Meal</a></li>
        <li><a href="/contactus" class="footer-link">Contact Us</a></li>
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
        <li><a href="/faq" class="footer-link">FAQs</a></li>
        <li><a href="/contactus" class="footer-link">Contact Support</a></li>
      </ul>
    </div>
    <div>
      <h3 class="footer-heading mb-2">Company</h3>
      <ul>
        <li><a href="/aboutus" class="footer-link">About Us</a></li>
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
    &copy; {{ date('Y') }} MerryMeal. All rights reserved.
  </div>
</footer>

</x-app-layout>
