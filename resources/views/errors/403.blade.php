<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - {{ translate_inc('access_denied') }} | {{ full_setting('site_name') ? localize(full_setting('site_name')) : config('app.name', 'Smart Supply Platform') }}</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.6); }
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .animate-pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-4xl w-full">
        <div class="text-center">
            
            <!-- Animated Icon -->
            <div class="mb-8 flex justify-center">
                <div class="relative animate-float">
                    <div class="h-32 w-32 bg-gradient-to-br from-red-500 to-orange-600 rounded-full flex items-center justify-center shadow-2xl animate-pulse-glow">
                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="absolute -top-2 -right-2 h-8 w-8 bg-yellow-400 rounded-full border-4 border-white flex items-center justify-center animate-pulse">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Error Code -->
            <h1 class="text-8xl lg:text-9xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-orange-500 to-yellow-500 mb-4">
                403
            </h1>

            <!-- Error Title -->
            <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-4">
                {{ translate_inc('access_denied') ?? 'Access Denied' }}
            </h2>

            <!-- Error Message -->
            <div class="bg-white rounded-2xl p-6 lg:p-8 shadow-xl border-2 border-red-100 mb-8 max-w-2xl mx-auto">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 text-left">
                        <p class="text-lg font-bold text-gray-900 mb-2">
                            {{ $exception->getMessage() ?: 'You do not have permission to access this resource.' }}
                        </p>
                        <p class="text-gray-600">
                            @if(str_contains($exception->getMessage(), 'inactive'))
                                Your account is currently inactive. Please contact support to reactivate your account.
                            @elseif(str_contains($exception->getMessage(), 'suspended'))
                                Your account has been suspended. Please contact our support team for assistance.
                            @elseif(str_contains($exception->getMessage(), 'pending'))
                                Your account is pending approval. Our team will review your account shortly.
                            @else
                                If you believe this is an error, please contact our support team.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Account Status Info (if available) -->
            @if(auth()->check())
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 mb-8 max-w-2xl mx-auto border border-blue-200">
                <div class="flex items-center justify-center gap-3 mb-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </span>
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-gray-900">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-sm text-gray-600">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
                
                @if(isset(auth()->user()->status))
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold
                    @switch(auth()->user()->status)
                        @case('active')
                            bg-green-100 text-green-700
                            @break
                        @case('inactive')
                            bg-gray-100 text-gray-700
                            @break
                        @case('suspended')
                            bg-red-100 text-red-700
                            @break
                        @case('pending')
                            bg-yellow-100 text-yellow-700
                            @break
                        @default
                            bg-gray-100 text-gray-700
                    @endswitch
                ">
                    <span class="h-2 w-2 rounded-full animate-pulse
                        @switch(auth()->user()->status)
                            @case('active')
                                bg-green-500
                                @break
                            @case('inactive')
                                bg-gray-500
                                @break
                            @case('suspended')
                                bg-red-500
                                @break
                            @case('pending')
                                bg-yellow-500
                                @break
                            @default
                                bg-gray-500
                        @endswitch
                    "></span>
                    Account Status: {{ ucfirst(auth()->user()->status ?? 'Unknown') }}
                </div>
                @endif
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ url('/') }}" 
                   class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    {{ translate_inc('return_to_home') ?? 'Return to Home' }}
                </a>

                <a href="{{ url('/contact-us') }}" 
                   class="px-8 py-4 bg-white text-gray-700 font-bold rounded-xl shadow-lg hover:shadow-xl transition-all border-2 border-gray-200 hover:border-indigo-600 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{ translate_inc('contact_support') ?? 'Contact Support' }}
                </a>

                @auth
               
                @endauth
            </div>

            <!-- Additional Help -->
            <div class="mt-12 text-center">
                <p class="text-sm text-gray-600 mb-3">
                    {{ translate_inc('need_immediate_assistance') ?? 'Need immediate assistance?' }}
                </p>
                <div class="flex flex-wrap gap-4 justify-center items-center text-sm">
                    @if(full_setting('contact_email'))
                    <a href="mailto:{{ full_setting('contact_email') }}" class="flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ full_setting('contact_email') }}
                    </a>
                    @endif
                    
                    @if(full_setting('phone_number'))
                    <a href="tel:{{ full_setting('phone_number') }}" class="flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ full_setting('phone_number') }}
                    </a>
                    @endif

                    @if(full_setting('whatsapp'))
                    <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', full_setting('whatsapp')) }}" target="_blank" class="flex items-center gap-2 text-green-600 hover:text-green-700 font-semibold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        {{ full_setting('whatsapp') }}
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Background Decoration -->
    <div class="fixed top-10 {{ app()->getLocale() == 'ar' ? 'right-10' : 'left-10' }} w-40 h-40 bg-gradient-to-br from-indigo-400 to-purple-600 rounded-full opacity-10 blur-3xl"></div>
    <div class="fixed bottom-10 {{ app()->getLocale() == 'ar' ? 'left-10' : 'right-10' }} w-40 h-40 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-full opacity-10 blur-3xl"></div>

</body>
</html>