@include('layouts.navigation')

<x-guest-layout>

    <style>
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
    </style>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone_number" :value="__('Phone Number')" />
            <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')" required />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <div class="mt-4" id="location-field">
            <x-input-label for="location" :value="__('Location')" />
            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location')" />
            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>

        <div class="mt-4" id="age-field" style="display: none;">
            <x-input-label for="age" :value="__('Age')" />
            <x-text-input id="age" class="block mt-1 w-full" type="number" name="age" :value="old('age')" />
            <x-input-error :messages="$errors->get('age')" class="mt-2" />
        </div>

        <div class="mt-4" id="disability-field" style="display: none;">
            <x-input-label for="disability" :value="__('Disability (Optional)')" />
            <x-text-input id="disability" class="block mt-1 w-full" type="text" name="disability" :value="old('disability')" />
            <x-input-error :messages="$errors->get('disability')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="role" :value="__('Role')" />
            <select id="role" name="role" class="block mt-1 w-full" required>
                <option value="member" selected>Member</option>
                <option value="caregiver">Caregiver</option>
                <option value="volunteer">Volunteer</option>
                <option value="partner">Partner</option>
                <option value="admin">Admin</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        function updateFormFields(role) {
            var ageField = document.getElementById('age-field');
            var disabilityField = document.getElementById('disability-field');
            var locationField = document.getElementById('location-field');

            ageField.style.display = 'none';
            disabilityField.style.display = 'none';
            locationField.style.display = 'block';

            if (role === 'member') {
                ageField.style.display = 'block';
                disabilityField.style.display = 'block';
            } else if (role === 'volunteer') {
                ageField.style.display = 'block';
            } else if (role === 'admin') {
                locationField.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateFormFields(document.getElementById('role').value);
        });

        document.getElementById('role').addEventListener('change', function () {
            updateFormFields(this.value);
        });
    </script>

    

</x-guest-layout>
<footer class="footer p-8 border-t-4 border-[#adc178] border-b border-gray-100 shadow-md">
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
