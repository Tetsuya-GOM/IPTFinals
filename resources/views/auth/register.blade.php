<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-white">{{ __('Create Account') }}</h2>
        <p class="mt-2 text-sm text-gray-400">{{ __('Sign up with email and password') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" id="registerForm" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-text-input id="name" class="block w-full bg-gray-800 border-gray-700 text-white placeholder-gray-500 focus:border-orange-500 focus:ring-orange-500 rounded-lg" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-text-input id="email" class="block w-full bg-gray-800 border-gray-700 text-white placeholder-gray-500 focus:border-orange-500 focus:ring-orange-500 rounded-lg" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Email or phone number" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="relative">
                <x-text-input id="password" class="block w-full bg-gray-800 border-gray-700 text-white placeholder-gray-500 focus:border-orange-500 focus:ring-orange-500 rounded-lg pr-10" type="password" name="password" required autocomplete="new-password" placeholder="Password" />
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <svg id="eyeIcon" class="h-5 w-5 text-gray-400 hover:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg id="eyeOffIcon" class="h-5 w-5 text-gray-400 hover:text-gray-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            
            <!-- Password Strength Indicator -->
            <div class="mt-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-400">{{ __('Password Strength') }}</span>
                    <span id="strengthText" class="text-xs font-medium text-gray-500">{{ __('None') }}</span>
                </div>
                <div class="mt-1 w-full bg-gray-700 rounded-full h-2">
                    <div id="strengthBar" class="h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <div class="mt-2 text-xs text-gray-500">
                    <p>{{ __('Use 8+ characters, including uppercase, lowercase, numbers & symbols') }}</p>
                </div>
            </div>
        </div>

        <!-- Confirm Password -->
        <div>
            <div class="relative">
                <x-text-input id="password_confirmation" class="block w-full bg-gray-800 border-gray-700 text-white placeholder-gray-500 focus:border-orange-500 focus:ring-orange-500 rounded-lg pr-10" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password" />
                <button type="button" id="toggleConfirmPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <svg id="eyeIconConfirm" class="h-5 w-5 text-gray-400 hover:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg id="eyeOffIconConfirm" class="h-5 w-5 text-gray-400 hover:text-gray-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            <div id="passwordMatch" class="mt-2 text-xs hidden">
                <span id="matchIcon"></span>
                <span id="matchText"></span>
            </div>
        </div>

        <!-- Terms and Privacy -->
        <div class="flex items-center">
            <input id="terms" type="checkbox" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-orange-500 focus:ring-orange-500 focus:border-orange-500" required>
            <label for="terms" class="ml-2 block text-sm text-gray-300">
                {{ __('I agree to the') }}
                <a href="#" class="text-orange-500 hover:text-orange-400">{{ __('Terms of Service') }}</a>
                {{ __('and') }}
                <a href="#" class="text-orange-500 hover:text-orange-400">{{ __('Privacy Policy') }}</a>
            </label>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-900 focus:ring-orange-500 transition duration-150 ease-in-out">
                {{ __('Create Account') }}
            </button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-400">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="font-medium text-orange-500 hover:text-orange-400">
                {{ __('Log In') }}
            </a>
        </p>
    </div>
</x-guest-layout>
