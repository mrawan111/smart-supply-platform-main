<!doctype html>
<html lang="{{ app()->getLocale() == 'ar' ? 'ar':'en' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl':'ltr' }}" >
<head>
<meta charset="utf-8" />
<meta name="livewire:navigate" content="true">

<title>                            {{ full_setting('site_name')?localize(full_setting('site_name')):translate_inc('smart_supply_market')  }} {{ $title ?? ' ' }}</title>
<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@vite(['resources/js/app.js'])

  <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-slide-in { animation: slideIn 0.5s ease-out; }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const allDropdowns = document.querySelectorAll('[id$="-dropdown"]');
            
            allDropdowns.forEach(d => {
                if (d.id !== id) d.classList.add('hidden');
            });
            
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const isToggle = event.target.closest('[data-dropdown-toggle]');
            if (!isToggle) {
                document.querySelectorAll('[id$="-dropdown"]').forEach(d => {
                    d.classList.add('hidden');
                });
            }
        });
    </script>
@livewireStyles
@notifyCss
@stack('styles')

</head>
<body>
    @livewire('employee.partials.header')
    <div class="fixed top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} z-[9999]">
    @include('notify::components.notify')
    </div>
    
{{ $slot ?? '' }}
    @livewire('customer.partials.footer')

@livewireScripts
@notifyJs
@stack('scripts')
<script>
    // إضافة هذا الكود في ملف layout الخاص بك (في نهاية body أو في ملف js منفصل)

document.addEventListener('livewire:initialized', () => {
    // الاستماع لحدث notify
    Livewire.on('notify', (data) => {
        showNotification(data[0].type, data[0].message);
    });
});

/**
 * عرض إشعار - Show Notification
 * @param {string} type - success, error, warning, info
 * @param {string} message - رسالة الإشعار
 */
function showNotification(type, message) {
    // إنشاء عنصر الإشعار
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 max-w-sm p-4 rounded-lg shadow-2xl transform transition-all duration-300 ease-in-out translate-x-full opacity-0`;
    
    // تحديد الألوان حسب النوع
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        warning: 'bg-yellow-500 text-white',
        info: 'bg-blue-500 text-white'
    };
    
    const icons = {
        success: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                  </svg>`,
        error: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>`,
        warning: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                 </svg>`,
        info: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
               </svg>`
    };
    
    notification.className += ` ${colors[type] || colors.info}`;
    
    notification.innerHTML = `
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
                ${icons[type] || icons.info}
            </div>
            <div class="flex-1">
                <p class="font-bold text-sm">${message}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="flex-shrink-0 hover:opacity-75">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    `;
    
    // إضافة إلى الصفحة
    document.body.appendChild(notification);
    
    // عرض الإشعار بعد delay صغير
    setTimeout(() => {
        notification.classList.remove('translate-x-full', 'opacity-0');
        notification.classList.add('translate-x-0', 'opacity-100');
    }, 10);
    
    // إخفاء الإشعار بعد 5 ثوان
    setTimeout(() => {
        notification.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// دعم الإشعارات من خلال Alpine.js (اختياري)
if (typeof Alpine !== 'undefined') {
    Alpine.magic('notify', () => {
        return (type, message) => showNotification(type, message);
    });
}
</script>
</body>
</html>