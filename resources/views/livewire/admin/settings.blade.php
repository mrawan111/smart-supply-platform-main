<div>
<main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-3 sm:px-4 lg:px-8 py-4 sm:py-8">
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-8">

<!-- Header -->
<div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-4 sm:p-8 lg:p-12 shadow-2xl">
<div class="absolute inset-0 bg-black/20"></div>
<div class="absolute inset-0 bg-gradient-to-r from-blue-400/20 via-purple-400/20 to-pink-400/20 animate-pulse"></div>
<div class="relative z-10">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
<div class="flex items-center gap-3 sm:gap-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 lg:h-20 lg:w-20 rounded-2xl sm:rounded-3xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-3xl sm:text-4xl lg:text-5xl shadow-2xl">
    ⚙️
</div>
<div>
    <h1 class="text-2xl sm:text-3xl lg:text-5xl font-black text-white mb-1 sm:mb-2 tracking-tight">
        {{ translate_inc('website_settings') }}
    </h1>
    <p class="text-blue-100 text-sm sm:text-lg lg:text-xl font-medium">
        {{ translate_inc('manage_all_settings') }}
    </p>
</div>
</div>
</div>
</div>
</div>

<!-- Success Message -->
@if (session()->has('success'))
<div class="bg-gradient-to-r from-green-500 to-emerald-600 border-l-4 border-green-300 rounded-xl sm:rounded-2xl p-3 sm:p-5 shadow-2xl animate-fade-in">
<div class="flex items-center gap-3 sm:gap-4">
<div class="h-10 w-10 sm:h-12 sm:w-12 rounded-lg sm:rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
<svg class="w-5 h-5 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
</svg>
</div>
<p class="text-white font-bold text-sm sm:text-lg">{{ session('success') }}</p>
</div>
</div>
@endif

<!-- Tabs Navigation -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl border border-white/20 overflow-x-auto">
<div class="flex flex-nowrap min-w-max sm:min-w-0 p-2 gap-2">
<button wire:click="$set('activeTab', 'branding')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'branding' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🎨 {{ translate_inc('branding') }}
</button>
<button wire:click="$set('activeTab', 'contact')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'contact' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
📞 {{ translate_inc('contact') }}
</button>
<button wire:click="$set('activeTab', 'banking')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'banking' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
💳 {{ translate_inc('banking') }}
</button>
<button wire:click="$set('activeTab', 'social')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'social' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
📱 {{ translate_inc('social_media') }}
</button>
<button wire:click="$set('activeTab', 'seo')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'seo' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🔍 {{ translate_inc('seo') }}
</button>
<button wire:click="$set('activeTab', 'analytics')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'analytics' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
📊 {{ translate_inc('analytics') }}
</button>
<button wire:click="$set('activeTab', 'business')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'business' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🏢 {{ translate_inc('business') }}
</button>
<button wire:click="$set('activeTab', 'localization')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'localization' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🌐 {{ translate_inc('localization') }}
</button>
<button wire:click="$set('activeTab', 'theme')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'theme' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🎨 {{ translate_inc('theme') }}
</button>
<button wire:click="$set('activeTab', 'notifications')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'notifications' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
🔔 {{ translate_inc('notifications') }}
</button>
<button wire:click="$set('activeTab', 'other')" 
class="px-4 py-3 rounded-xl font-bold text-sm transition-all whitespace-nowrap {{ $activeTab === 'other' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
⚡ {{ translate_inc('other') }}
</button>
</div>
</div>

<!-- Form -->
<form wire:submit.prevent="save">
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/20">

<!-- Branding Tab -->
@if($activeTab === 'branding')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('branding_logos') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Favicon -->
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('favicon') }}</label>
@if($favicon_preview)
<img src="{{ Storage::url($favicon_preview) }}" class="w-16 h-16 rounded-lg mb-2 bg-white p-2">
@endif
<input type="file" wire:model="favicon" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
@error('favicon') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
</div>

<!-- Logo -->
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('main_logo') }}</label>
@if($logo_preview)
<img src="{{ Storage::url($logo_preview) }}" class="h-16 mb-2 bg-white p-2 rounded-lg">
@endif
<input type="file" wire:model="logo" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
@error('logo') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
</div>

<!-- Home Logo -->
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('home_logo') }}</label>
@if($home_logo_preview)
<img src="{{ Storage::url($home_logo_preview) }}" class="h-16 mb-2 bg-white p-2 rounded-lg">
@endif
<input type="file" wire:model="home_logo" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
</div>

<!-- Dark Logo -->
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('dark_logo') }}</label>
@if($dark_logo_preview)
<img src="{{ Storage::url($dark_logo_preview) }}" class="h-16 mb-2 bg-white p-2 rounded-lg">
@endif
<input type="file" wire:model="dark_logo" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
</div>

<!-- Mobile Logo -->
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('mobile_logo') }}</label>
@if($mobile_logo_preview)
<img src="{{ Storage::url($mobile_logo_preview) }}" class="h-16 mb-2 bg-white p-2 rounded-lg">
@endif
<input type="file" wire:model="mobile_logo" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
</div>
</div>
</div>
@endif

<!-- Contact Tab -->
@if($activeTab === 'contact')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('contact_information') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('contact_email') }}</label>
<input type="email" wire:model="contact_email"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
@error('contact_email') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('support_email') }}</label>
<input type="email" wire:model="support_email"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('sales_email') }}</label>
<input type="email" wire:model="sales_email"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('phone_number') }}</label>
<input type="text" wire:model="phone_number"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('second_phone_number') }}</label>
<input type="text" wire:model="second_phone_number"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('whatsapp') }}</label>
<input type="text" wire:model="whatsapp"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('second_whatsapp') }}</label>
<input type="text" wire:model="second_whatsapp"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div class="md:col-span-2">
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('main_address') }}</label>
<textarea wire:model="address" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
</div>

<!-- Branch Addresses -->
<div class="mt-6">
<div class="flex items-center justify-between mb-4">
<h3 class="text-xl font-bold text-white">{{ translate_inc('branch_addresses') }}</h3>
<button type="button" wire:click="addBranchAddress"
class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold text-sm transition-all">
+ {{ translate_inc('add_branch') }}
</button>
</div>

@foreach($branch_addresses as $index => $branch)
<div class="bg-white/5 rounded-lg p-4 mb-3">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
@if(is_array($branch))
<input type="text" wire:model="branch_addresses.{{ $index }}.name" placeholder="{{ translate_inc('branch_name') }}"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
<input type="text" wire:model="branch_addresses.{{ $index }}.address" placeholder="{{ translate_inc('branch_address') }}"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
@else
<input type="text" wire:model="branch_addresses.{{ $index }}" placeholder="{{ translate_inc('branch_name_address') }}"
class="w-full md:col-span-2 px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
@endif
</div>
<button type="button" wire:click="removeBranchAddress({{ $index }})"
class="text-red-400 hover:text-red-300 text-sm font-bold">
{{ translate_inc('remove') }}
</button>
</div>
@endforeach
</div>
</div>
@endif

<!-- Banking Tab -->
@if($activeTab === 'banking')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('banking_payment_settings') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('bank_name') }}</label>
<input type="text" wire:model="bank_name"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('bank_account') }}</label>
<input type="text" wire:model="bank_account"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('iban') }}</label>
<input type="text" wire:model="iban"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('swift_code') }}</label>
<input type="text" wire:model="swift_code"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('payment_email') }}</label>
<input type="email" wire:model="payment_email"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>

<div class="border-t border-white/20 pt-6 mt-6">
<h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('paypal_settings') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('paypal_client_id') }}</label>
<input type="text" wire:model="paypal_client_id"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('paypal_secret') }}</label>
<input type="password" wire:model="paypal_secret"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<div class="border-t border-white/20 pt-6 mt-6">
<h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('stripe_settings') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('stripe_public_key') }}</label>
<input type="text" wire:model="stripe_public_key"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('stripe_secret_key') }}</label>
<input type="password" wire:model="stripe_secret_key"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>
</div>
@endif

<!-- Social Media Tab -->
@if($activeTab === 'social')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('social_media_links') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">📘 {{ translate_inc('facebook') }}</label>
<input type="url" wire:model="facebook_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">𝕏 {{ translate_inc('twitter') }}</label>
<input type="url" wire:model="twitter_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">📸 {{ translate_inc('instagram') }}</label>
<input type="url" wire:model="instagram_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">💼 {{ translate_inc('linkedin') }}</label>
<input type="url" wire:model="linkedin_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">▶️ {{ translate_inc('youtube') }}</label>
<input type="url" wire:model="youtube_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">🎵 {{ translate_inc('tiktok') }}</label>
<input type="url" wire:model="tiktok_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">👻 {{ translate_inc('snapchat') }}</label>
<input type="url" wire:model="snapchat_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">💬 {{ translate_inc('whatsapp') }}</label>
<input type="url" wire:model="whatsapp_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">✈️ {{ translate_inc('telegram') }}</label>
<input type="url" wire:model="telegram_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">📌 {{ translate_inc('pinterest') }}</label>
<input type="url" wire:model="pinterest_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">🔴 {{ translate_inc('reddit') }}</label>
<input type="url" wire:model="reddit_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">💻 {{ translate_inc('github') }}</label>
<input type="url" wire:model="github_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">🎨 {{ translate_inc('behance') }}</label>
<input type="url" wire:model="behance_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">🏀 {{ translate_inc('dribbble') }}</label>
<input type="url" wire:model="dribbble_url"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>
@endif

<!-- SEO Tab -->
@if($activeTab === 'seo')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('seo_meta_settings') }}</h2>

<!-- Site Name -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('site_name') }} *</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<input type="text" wire:model="site_name_ar" required
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
@error('site_name_ar') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<input type="text" wire:model="site_name_en" required
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
@error('site_name_en') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
</div>
</div>
</div>

<!-- Sub Site Name -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('sub_site_name') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<input type="text" wire:model="sub_site_name_ar"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<input type="text" wire:model="sub_site_name_en"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<!-- Site Description -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('site_description') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<textarea wire:model="site_description_ar" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<textarea wire:model="site_description_en" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
</div>
</div>

<!-- Meta Title -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('meta_title') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<input type="text" wire:model="meta_title_ar"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<input type="text" wire:model="meta_title_en"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<!-- Meta Description -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('meta_description') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<textarea wire:model="meta_description_ar" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<textarea wire:model="meta_description_en" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
</div>
</div>

<!-- Meta Keywords -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('meta_keywords') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('arabic') }}</label>
<input type="text" wire:model="meta_keywords_ar" placeholder="keyword1, keyword2, keyword3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
<div>
<label class="block text-white/60 mb-2 text-sm">{{ translate_inc('english') }}</label>
<input type="text" wire:model="meta_keywords_en" placeholder="keyword1, keyword2, keyword3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<!-- Meta Image -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-lg font-bold text-white mb-4">{{ translate_inc('meta_image') }} (OG Image)</h3>
@if($meta_image_preview)
<img src="{{ Storage::url($meta_image_preview) }}" class="h-32 mb-3 rounded-lg">
@endif
<input type="file" wire:model="meta_image" accept="image/*"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700">
</div>

<!-- Site Verification -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('google_site_verification') }}</label>
<input type="text" wire:model="google_site_verification"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('bing_site_verification') }}</label>
<input type="text" wire:model="bing_site_verification"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>
@endif

<!-- Analytics Tab -->
@if($activeTab === 'analytics')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('analytics_tracking') }}</h2>

<div class="grid grid-cols-1 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('google_analytics_id') }}</label>
<input type="text" wire:model="google_analytics_id" placeholder="G-XXXXXXXXXX"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('facebook_pixel_id') }}</label>
<input type="text" wire:model="facebook_pixel_id"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('tiktok_pixel_id') }}</label>
<input type="text" wire:model="tiktok_pixel_id"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('custom_header_scripts') }}</label>
<textarea wire:model="custom_header_scripts" rows="6" placeholder="<script>...</script>"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 font-mono"></textarea>
<p class="text-white/60 text-xs mt-1">{{ translate_inc('scripts_added_to_head') }}</p>
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('custom_footer_scripts') }}</label>
<textarea wire:model="custom_footer_scripts" rows="6" placeholder="<script>...</script>"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400 font-mono"></textarea>
<p class="text-white/60 text-xs mt-1">{{ translate_inc('scripts_added_before_body_close') }}</p>
</div>
</div>
</div>
@endif

<!-- Business Tab -->
@if($activeTab === 'business')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('business_information') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('vat') }} (%)</label>
<input type="number" wire:model="vat" min="0" step="0.01"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('charge') }} (%)</label>
<input type="number" wire:model="charge" min="0" step="0.01"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('revenue_account_id') }}</label>
<input type="number" wire:model="revenue_account_id" min="0"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('tax_id') }}</label>
<input type="number" wire:model="tax_id" min="0"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('currency') }}</label>
<input type="text" wire:model="currency"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>
@endif

<!-- Localization Tab -->
@if($activeTab === 'localization')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('localization_settings') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('default_language') }}</label>
<select wire:model="default_language"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
<option value="en">English</option>
<option value="ar">العربية</option>
<option value="fr">Français</option>
<option value="es">Español</option>
</select>
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('timezone') }}</label>
<select wire:model="timezone"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
<option value="Africa/Cairo">Africa/Cairo (UTC+2)</option>
<option value="Asia/Dubai">Asia/Dubai (UTC+4)</option>
<option value="Asia/Riyadh">Asia/Riyadh (UTC+3)</option>
<option value="Europe/London">Europe/London (UTC+0)</option>
<option value="America/New_York">America/New_York (UTC-5)</option>
<option value="Asia/Tokyo">Asia/Tokyo (UTC+9)</option>
</select>
</div>
</div>
</div>
@endif

<!-- Theme Tab -->
@if($activeTab === 'theme')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('theme_settings') }}</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('primary_color') }}</label>
<div class="flex gap-3">
<input type="color" wire:model="theme_color"
class="h-12 w-20 bg-white/10 border-2 border-white/20 rounded-lg cursor-pointer">
<input type="text" wire:model="theme_color"
class="flex-1 px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
</div>
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('secondary_color') }}</label>
<div class="flex gap-3">
<input type="color" wire:model="secondary_color"
class="h-12 w-20 bg-white/10 border-2 border-white/20 rounded-lg cursor-pointer">
<input type="text" wire:model="secondary_color"
class="flex-1 px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<div class="bg-white/5 rounded-lg p-4">
<label class="flex items-center gap-3 cursor-pointer">
<input type="checkbox" wire:model="dark_mode_enabled"
class="w-6 h-6 rounded bg-white/10 border-2 border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500">
<span class="text-white font-bold">{{ translate_inc('enable_dark_mode') }}</span>
</label>
</div>
</div>
@endif

<!-- Notifications Tab -->
@if($activeTab === 'notifications')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('notification_settings') }}</h2>

<!-- SMTP Settings -->
<div class="bg-white/5 rounded-lg p-4 mb-6">
<h3 class="text-xl font-bold text-white mb-4">📧 {{ translate_inc('smtp_settings') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('smtp_host') }}</label>
<input type="text" wire:model="smtp_host"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('smtp_port') }}</label>
<input type="text" wire:model="smtp_port"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('smtp_username') }}</label>
<input type="text" wire:model="smtp_username"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('smtp_password') }}</label>
<input type="password" wire:model="smtp_password"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('smtp_encryption') }}</label>
<select wire:model="smtp_encryption"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
<option value="">{{ translate_inc('none') }}</option>
<option value="tls">TLS</option>
<option value="ssl">SSL</option>
</select>
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('from_email') }}</label>
<input type="email" wire:model="from_email"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('from_name') }}</label>
<input type="text" wire:model="from_name"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>

<!-- SMS Settings -->
<div class="bg-white/5 rounded-lg p-4">
<h3 class="text-xl font-bold text-white mb-4">💬 {{ translate_inc('sms_settings') }}</h3>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('sms_gateway') }}</label>
<input type="text" wire:model="sms_gateway"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('sms_api_key') }}</label>
<input type="text" wire:model="sms_api_key"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('sms_sender_id') }}</label>
<input type="text" wire:model="sms_sender_id"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>
</div>
</div>
</div>
@endif

<!-- Other Tab -->
@if($activeTab === 'other')
<div class="p-4 sm:p-8 space-y-6">
<h2 class="text-2xl font-black text-white mb-6">{{ translate_inc('other_settings') }}</h2>

<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('website_link') }}</label>
<input type="url" wire:model="link"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400">
</div>

<div class="bg-white/5 rounded-lg p-4">
<label class="flex items-center gap-3 cursor-pointer mb-4">
<input type="checkbox" wire:model="maintenance_mode"
class="w-6 h-6 rounded bg-white/10 border-2 border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500">
<span class="text-white font-bold">{{ translate_inc('maintenance_mode') }}</span>
</label>

@if($maintenance_mode)
<div>
<label class="block text-white font-bold mb-2 text-sm">{{ translate_inc('maintenance_message') }}</label>
<textarea wire:model="maintenance_message" rows="3"
class="w-full px-4 py-3 bg-white/10 border-2 border-white/20 rounded-lg text-white text-sm placeholder-white/40 focus:outline-none focus:border-blue-400"></textarea>
</div>
@endif
</div>

<div class="bg-white/5 rounded-lg p-4">
<label class="flex items-center gap-3 cursor-pointer">
<input type="checkbox" wire:model="enable_cookie_consent"
class="w-6 h-6 rounded bg-white/10 border-2 border-white/20 text-blue-600 focus:ring-2 focus:ring-blue-500">
<span class="text-white font-bold">{{ translate_inc('enable_cookie_consent') }}</span>
</label>
</div>
</div>
@endif

</div>

<!-- Save Button -->
<div class="bg-white/10 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl border border-white/20 p-4 sm:p-6">
<div class="flex items-center justify-end gap-4">
<button type="submit"
class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-xl font-bold text-lg shadow-lg transition-all transform hover:scale-105">
💾 {{ translate_inc('save_settings') }}
</button>
</div>
</div>
</form>

</div>
</main>
</div
