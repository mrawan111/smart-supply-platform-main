<?php
// localize
// =====================================================
// مساعد الترجمة المحسن لمنصة مصر
// Enhanced Translation Helper for Egypt Platform
// ملف: app/Helpers/TranslationHelper.php
// =====================================================

use App\Models\Language;
use App\Models\{Translation,FullSettings,Course,User,HighlightSection,WalletTransaction,PaymentIntegration,Enrollment,InstitutionalWork};
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// =====================================================
// دوال الترجمة الأساسية - Core Translation Functions
// =====================================================

if (!function_exists('trans_key')) {
    /**
     * ترجمة المفتاح من قاعدة البيانات مع الكاش
     * Translate key from database with caching
     * 
     * @param string $key مفتاح الترجمة
     * @param array $replace المتغيرات للاستبدال
     * @param string|null $locale اللغة المطلوبة
     * @param bool $fallback استخدام اللغة الاحتياطية
     * @return string النص المترجم
     */
    function trans_key(string $key, array $replace = [], ?string $locale = null, bool $fallback = true): string
    {
        // تحديد اللغة المطلوبة
        $locale = $locale ?? app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');
        
        // إنشاء مفتاح الكاش
        $cacheKey = "translation_{$locale}_{$key}";
        $cacheDuration = config('translation.cache_duration', 3600); // ساعة واحدة افتراضياً
        
        try {
            // محاولة الحصول على الترجمة من الكاش
            $translation = Cache::remember($cacheKey, $cacheDuration, function () use ($key, $locale, $fallback, $fallbackLocale) {
                // البحث عن الترجمة في قاعدة البيانات
                $translationRecord = Translation::where('key', $key)
                    ->where('locale', $locale)
                    ->where('status', 'active')
                    ->first();
                
                // إذا لم توجد الترجمة ومطلوب الاحتياطي
                if (!$translationRecord && $fallback && $locale !== $fallbackLocale) {
                    $translationRecord = Translation::where('key', $key)
                        ->where('locale', $fallbackLocale)
                        ->where('status', 'active')
                        ->first();
                }
                
                return $translationRecord ? $translationRecord->value : null;
            });
            
            // إذا لم توجد الترجمة، إرجاع المفتاح أو قيمة افتراضية
            if ($translation === null) {
                // محاولة الحصول على الترجمة من ملفات Laravel التقليدية
                $laravelTranslation = __($key, $replace, $locale);
                
                if ($laravelTranslation !== $key) {
                    return $laravelTranslation;
                }
                
                // تسجيل المفتاح المفقود للمراجعة
                Log::notice("Missing translation for key: {$key} in locale: {$locale}");
                
                // إرجاع نسخة منسقة من المفتاح
                return format_missing_translation_key($key);
            }
            
            // تطبيق الاستبدالات إذا وجدت
            if (!empty($replace)) {
                foreach ($replace as $search => $replacement) {
                    $translation = str_replace(":{$search}", $replacement, $translation);
                }
            }
            
            return $translation;
            
        } catch (\Exception $e) {
            Log::error("Translation error for key {$key}: " . $e->getMessage());
            return format_missing_translation_key($key);
        }
    }
}

if (!function_exists('translate')) {
    /**
     * دالة ترجمة مبسطة - اختصار لـ trans_key
     * Simplified translation function - shortcut for trans_key
     * 
     * @param string $key مفتاح الترجمة
     * @param array $replace المتغيرات للاستبدال
     * @param string|null $locale اللغة المطلوبة
     * @return string النص المترجم
     */
    function translate(string $key, array $replace = [], ?string $locale = null): string
    {
        return trans_key($key, $replace, $locale);
    }
}

if (!function_exists('t')) {
    /**
     * دالة ترجمة مختصرة جداً
     * Very short translation function
     * 
     * @param string $key مفتاح الترجمة
     * @param array $replace المتغيرات للاستبدال
     * @return string النص المترجم
     */
    function t(string $key, array $replace = []): string
    {
        return trans_key($key, $replace);
    }
}

// =====================================================
// دوال اللغات والمناطق المحلية - Language and Locale Functions
// =====================================================

if (!function_exists('get_locales')) {
    /**
     * الحصول على قائمة اللغات المفعلة
     * Get list of active languages
     * 
     * @param bool $withCache استخدام الكاش
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_locales(bool $withCache = true): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = 'active_locales';
        $cacheDuration = 7200; // ساعتان
        
        if (!$withCache) {
            return Language::where('status', 1)
                         
                        //   ->orderBy('sort_order')
                          ->get();
        }
        
        return Cache::remember($cacheKey, $cacheDuration, function () {
            return Language::where('status', 1)
                           
                        //   ->orderBy('sort_order')
                          ->get();
        });
    }
}

if (!function_exists('get_locale_name')) {
    /**
     * الحصول على اسم اللغة
     * Get language name
     * 
     * @param string $locale كود اللغة
     * @param string|null $displayLocale لغة العرض
     * @return string اسم اللغة
     */
    function get_locale_name(string $locale, ?string $displayLocale = null): string
    {
        $displayLocale = $displayLocale ?? app()->getLocale();
        $cacheKey = "locale_name_{$locale}_{$displayLocale}";
        
        return Cache::remember($cacheKey, 3600, function () use ($locale, $displayLocale) {
            $locales = get_locales();
            $localeObj = $locales->where('locale', $locale)->first();
            
            if (!$localeObj) {
                return $locale;
            }
            
            // إذا كان لديه أسماء متعددة اللغات
            if ($localeObj->names && is_array($localeObj->names)) {
                return $localeObj->names[$displayLocale] ?? $localeObj->names['en'] ?? $localeObj->name;
            }
            
            return $localeObj->name ?? $locale;
        });
    }
}

if (!function_exists('get_current_locale')) {
    /**
     * الحصول على اللغة الحالية مع معلومات إضافية
     * Get current locale with additional information
     * 
     * @return array معلومات اللغة الحالية
     */
    function get_current_locale(): array
    {
        $currentLocale = app()->getLocale();
        $locales = get_locales();
        $localeObj = $locales->where('locale', $currentLocale)->first();
        
        if (!$localeObj) {
            return [
                'locale' => $currentLocale,
                'name' => $currentLocale,
                'direction' => 'ltr',
                'flag' => null,
            ];
        }
        
        return [
            'locale' => $localeObj->locale,
            'name' => $localeObj->name,
            'direction' => $localeObj->direction ?? ($currentLocale === 'ar' ? 'rtl' : 'ltr'),
            'flag' => $localeObj->flag,
            'is_default' => $localeObj->is_default ?? false,
        ];
    }
}

if (!function_exists('is_locale_available')) {
    /**
     * التحقق من توفر اللغة
     * Check if locale is available
     * 
     * @param string $locale كود اللغة
     * @return bool هل اللغة متوفرة
     */
    function is_locale_available(string $locale): bool
    {
        $availableLocales = get_locales()->pluck('locale')->toArray();
        return in_array($locale, $availableLocales);
    }
}

if (!function_exists('get_fallback_locale')) {
    /**
     * الحصول على اللغة الاحتياطية
     * Get fallback locale
     * 
     * @return string اللغة الاحتياطية
     */
    function get_fallback_locale(): string
    {
        return config('app.fallback_locale', 'en');
    }
}

// =====================================================
// دوال المحتوى متعدد اللغات - Multilingual Content Functions
// =====================================================
if (!function_exists('localize')) {
    /**
     * استخراج النص المترجم حسب اللغة الحالية
     * Extract localized value safely (handles JSON, nested JSON, or plain text)
     *
     * @param mixed $data  القيمة متعددة اللغات أو النص الخام
     * @param bool $allLangs  إذا true يعيد جميع اللغات كمصفوفة
     * @param string|null $fallback  النص الاحتياطي في حال عدم العثور على ترجمة
     * @return string|array|null
     */
    function localize($data, bool $allLangs = false, ?string $fallback = null)
    {
        if ($data === null || $data === '') {
            return $fallback;
        }

        // Return all languages if requested
        if ($allLangs) {
            if (is_array($data)) {
                return $data;
            }

            $decoded = json_decode($data, true);
            return (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['default' => $data];
        }

        // Get current locale automatically
        $locale = app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'en');

        // --- Decode safely even if double-encoded ---
        $decoded = $data;
        $attempts = 0;
        while (is_string($decoded) && $attempts < 3) {
            $temp = json_decode($decoded, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($temp)) {
                $decoded = $temp;
            } else {
                break;
            }
            $attempts++;
        }

        // If it's still not an array, treat it as plain text or number
        if (!is_array($decoded)) {
            return (string) $decoded;
        }

        // --- Try to return the localized text ---
        if (!empty($decoded[$locale])) {
            return $decoded[$locale];
        }

        if (!empty($decoded[$fallbackLocale])) {
            return $decoded[$fallbackLocale];
        }

        // --- Return first non-empty available value ---
        foreach ($decoded as $v) {
            if (!empty($v)) {
                return $v;
            }
        }

        return $fallback;
    }
}

if (!function_exists('localize_model_attribute')) {
    /**
     * ترجمة خاصية النموذج متعددة اللغات
     * Localize model multilingual attribute
     * 
     * @param mixed $model النموذج
     * @param string $attribute اسم الخاصية
     * @param string|null $locale اللغة المطلوبة
     * @param string|null $fallback النص البديل
     * @return string|null النص المترجم
     */
    function localize_model_attribute($model, string $attribute, ?string $locale = null, ?string $fallback = null): ?string
    {
        if (!$model || !isset($model->$attribute)) {
            return $fallback;
        }
        
        return localize($model->$attribute, $locale, false, $fallback);
    }
}

if (!function_exists('create_multilingual_content')) {
    /**
     * إنشاء محتوى متعدد اللغات
     * Create multilingual content
     * 
     * @param array $content المحتوى بلغات مختلفة
     * @return string JSON للمحتوى متعدد اللغات
     */
    function create_multilingual_content(array $content): string
    {
        // تنظيف المحتوى من القيم الفارغة
        $cleanContent = array_filter($content, function($value) {
            return !empty(trim($value));
        });
        
        return json_encode($cleanContent, JSON_UNESCAPED_UNICODE);
    }
}

// =====================================================
// دوال إدارة الترجمات - Translation Management Functions
// =====================================================

if (!function_exists('add_translation')) {
    /**
     * إضافة ترجمة جديدة
     * Add new translation
     * 
     * @param string $key مفتاح الترجمة
     * @param string $value القيمة
     * @param string $locale اللغة
     * @param string $group المجموعة
     * @return bool نجح الإضافة
     */
    function add_translation(string $key, string $value, string $locale, string $group = 'general'): bool
    {
        try {
            Translation::updateOrCreate(
                ['key' => $key, 'locale' => $locale],
                [
                    'value' => $value,
                    'group' => $group,
                    'status' => 'active',
                    'created_by' => auth()->id(),
                ]
            );
            
            // مسح الكاش
            Cache::forget("translation_{$locale}_{$key}");
            
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to add translation: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('update_translation')) {
    /**
     * تحديث ترجمة موجودة
     * Update existing translation
     * 
     * @param string $key مفتاح الترجمة
     * @param string $value القيمة الجديدة
     * @param string $locale اللغة
     * @return bool نجح التحديث
     */
    function update_translation(string $key, string $value, string $locale): bool
    {
        try {
            $translation = Translation::where('key', $key)
                                    ->where('locale', $locale)
                                    ->first();
            
            if ($translation) {
                $translation->update([
                    'value' => $value,
                    'updated_by' => auth()->id(),
                ]);
                
                // مسح الكاش
                Cache::forget("translation_{$locale}_{$key}");
                
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            Log::error("Failed to update translation: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('delete_translation')) {
    /**
     * حذف ترجمة
     * Delete translation
     * 
     * @param string $key مفتاح الترجمة
     * @param string|null $locale اللغة (null لحذف جميع اللغات)
     * @return bool نجح الحذف
     */
    function delete_translation(string $key, ?string $locale = null): bool
    {
        try {
            $query = Translation::where('key', $key);
            
            if ($locale) {
                $query->where('locale', $locale);
            }
            
            $translations = $query->get();
            
            foreach ($translations as $translation) {
                Cache::forget("translation_{$translation->locale}_{$key}");
                $translation->delete();
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to delete translation: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('clear_translation_cache')) {
    /**
     * مسح كاش الترجمات
     * Clear translation cache
     * 
     * @param string|null $locale لغة محددة أو جميع اللغات
     * @return void
     */
    function clear_translation_cache(?string $locale = null): void
    {
        try {
            if ($locale) {
                // مسح كاش لغة محددة
                $pattern = "translation_{$locale}_*";
                Cache::forget($pattern);
            } else {
                // مسح جميع كاش الترجمات
                $locales = get_locales()->pluck('locale');
                foreach ($locales as $loc) {
                    $pattern = "translation_{$loc}_*";
                    Cache::forget($pattern);
                }
            }
            
            // مسح كاش اللغات أيضاً
            Cache::forget('active_locales');
        } catch (\Exception $e) {
            Log::error("Failed to clear translation cache: " . $e->getMessage());
        }
    }
}

// =====================================================
// دوال مساعدة للتنسيق - Formatting Helper Functions
// =====================================================

if (!function_exists('format_missing_translation_key')) {
    /**
     * تنسيق مفتاح الترجمة المفقود
     * Format missing translation key
     * 
     * @param string $key مفتاح الترجمة
     * @return string المفتاح المنسق
     */
    function format_missing_translation_key(string $key): string
    {
        // تحويل النقاط إلى مسافات
        $formatted = str_replace('.', ' ', $key);
        
        // تحويل الشرطات السفلية إلى مسافات
        $formatted = str_replace('_', ' ', $formatted);
        
        // جعل أول حرف كبير
        $formatted = Str::title($formatted);
        
        return $formatted;
    }
}

if (!function_exists('get_translation_progress')) {
    /**
     * الحصول على تقدم الترجمة للغة معينة
     * Get translation progress for specific language
     * 
     * @param string $locale اللغة
     * @param string $baseLocale اللغة المرجعية
     * @return array إحصائيات التقدم
     */
    function get_translation_progress(string $locale, string $baseLocale = 'en'): array
    {
        try {
            $totalKeys = Translation::where('locale', $baseLocale)->count();
            $translatedKeys = Translation::where('locale', $locale)->count();
            
            $percentage = $totalKeys > 0 ? round(($translatedKeys / $totalKeys) * 100, 2) : 0;
            
            return [
                'total' => $totalKeys,
                'translated' => $translatedKeys,
                'missing' => $totalKeys - $translatedKeys,
                'percentage' => $percentage,
            ];
        } catch (\Exception $e) {
            Log::error("Failed to get translation progress: " . $e->getMessage());
            return [
                'total' => 0,
                'translated' => 0,
                'missing' => 0,
                'percentage' => 0,
            ];
        }
    }
}

if (!function_exists('get_missing_translations')) {
    /**
     * الحصول على الترجمات المفقودة
     * Get missing translations
     * 
     * @param string $locale اللغة
     * @param string $baseLocale اللغة المرجعية
     * @param int $limit عدد النتائج
     * @return array الترجمات المفقودة
     */
    function get_missing_translations(string $locale, string $baseLocale = 'en', int $limit = 100): array
    {
        try {
            $baseKeys = Translation::where('locale', $baseLocale)
                                 ->pluck('key')
                                 ->toArray();
            
            $translatedKeys = Translation::where('locale', $locale)
                                       ->pluck('key')
                                       ->toArray();
            
            $missingKeys = array_diff($baseKeys, $translatedKeys);
            
            return array_slice($missingKeys, 0, $limit);
        } catch (\Exception $e) {
            Log::error("Failed to get missing translations: " . $e->getMessage());
            return [];
        }
    }
}

// =====================================================
// دوال التكامل مع Laravel - Laravel Integration Functions
// =====================================================

if (!function_exists('set_app_locale')) {
    /**
     * تحديد لغة التطبيق مع التحقق
     * Set application locale with validation
     * 
     * @param string $locale اللغة المطلوبة
     * @return bool نجح التحديد
     */
    function set_app_locale(string $locale): bool
    {
        if (!is_locale_available($locale)) {
            return false;
        }
        
        try {
            App::setLocale($locale);
            
            // تحديث الجلسة
            session(['locale' => $locale]);
            
            // تسجيل الحدث للإحصائيات
            if (function_exists('track_event')) {
                track_event('locale_changed', [
                    'category' => 'localization',
                    'action' => 'change_locale',
                    'label' => $locale,
                ]);
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to set locale: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('detect_user_locale')) {
    /**
     * اكتشاف لغة المستخدم المفضلة
     * Detect user preferred locale
     * 
     * @return string اللغة المكتشفة
     */
    function detect_user_locale(): string
    {
        // 1. التحقق من لغة المستخدم المسجل
        if (auth()->check() && auth()->user()->language) {
            $userLang = auth()->user()->language;
            if (is_locale_available($userLang)) {
                return $userLang;
            }
        }
        
        // 2. التحقق من الجلسة
        if (session()->has('locale')) {
            $sessionLang = session('locale');
            if (is_locale_available($sessionLang)) {
                return $sessionLang;
            }
        }
        
        // 3. التحقق من الكوكيز
        if (request()->hasCookie('locale')) {
            $cookieLang = request()->cookie('locale');
            if (is_locale_available($cookieLang)) {
                return $cookieLang;
            }
        }
        
        // 4. اكتشاف من متصفح المستخدم
        $acceptLanguage = request()->header('Accept-Language');
        if ($acceptLanguage) {
            $browserLangs = explode(',', $acceptLanguage);
            foreach ($browserLangs as $lang) {
                $lang = trim(substr($lang, 0, 2));
                if (is_locale_available($lang)) {
                    return $lang;
                }
            }
        }
        
        // 5. إرجاع اللغة الافتراضية
        return get_fallback_locale();
    }
}

// =====================================================
// ملاحظات للمطورين - Developer Notes
// =====================================================

/*
تعليمات الاستخدام:

1. إضافة الملف إلى composer.json:
   "autoload": {
       "files": [
           "app/Helpers/TranslationHelper.php"
       ]
   }

2. إنشاء جداول قاعدة البيانات:
   - languages: معلومات اللغات
   - translations: مفاتيح الترجمة

3. أمثلة الاستخدام:
   
   // ترجمة أساسية
   echo translate('welcome_message');
   echo t('hello_world');
   
   // ترجمة مع متغيرات
   echo translate('welcome_user', ['name' => 'أحمد']);
   
   // استخراج من JSON
   echo localize($model->title);
   echo localize_model_attribute($service, 'description');
   
   // إدارة اللغات
   $locales = get_locales();
   $currentLang = get_current_locale();
   
   // تحديد اللغة
   set_app_locale('ar');

4. إعدادات config/translation.php:
   return [
       'cache_duration' => 3600,
       'log_missing_keys' => true,
       'auto_translate' => false,
   ];

5. ميدل وير للغة:
   public function handle($request, Closure $next)
   {
       $locale = detect_user_locale();
       set_app_locale($locale);
       return $next($request);
   }

نصائح الأداء:
- استخدم الكاش بذكاء
- تجنب الاستعلامات المتكررة
- استخدم eager loading للترجمات
- راقب حجم ملفات الترجمة

الأمان:
- تحقق من المدخلات
- استخدم prepared statements
- تجنب XSS في النصوص المترجمة
- سجل محاولات التلاعب
*/
 


if (!function_exists('trx')) {
    /**
     * دالة ترجمة مبسطة - اختصار لـ trx
     * Simplified translation function - shortcut for trx
     * 
     * @param string $key مفتاح الترجمة
     */
    function trx(string $key): string
    {
        
        return $key;
    }
}
// use Stichoza\GoogleTranslate\GoogleTranslate;
// Maximum execution time of 30 seconds exceeded
// 
// if (!function_exists('trx')) {
//     /**
//      * Dynamic translation helper based on current app locale.
//      *
//      * @param string $key The text to be translated (default in English)
//      * @return string The translated text based on current app locale
//      */
//     function trx(string $key): string
//     {
//         $locale = app()->getLocale();      // Get current app language (e.g., 'ar', 'en', 'fr')
//         $default = 'ar';                   // Default source language

//         // If current language is English, return the key directly
//         if ($locale === $default) {
//             return $key;
//         }

//         try {
//             $translator = new GoogleTranslate($locale, $default);
//             return $translator->translate($key);
//         } catch (\Exception $e) {
//             return $key; // fallback if translation fails
//         }
//     }
// }

if (!function_exists('translate_inc')) {
    /**
     * Simple translation function
     *
     * @param string|null $key Translation key
     * @param array $replace Variables to replace
     * @param string|null $locale Target language
     * @return string Translated text
     */
    function translate_inc(?string $key, array $replace = [], ?string $locale = null): string
    {
        if (empty($key)) {
            return '';
        }

        try {
            $locale = $locale ?? app()->getLocale();
            $fallbackLocale = config('app.fallback_locale', 'ar');
            $cacheKey = "trans_inc_{$locale}_{$key}";

            $translation = Cache::remember($cacheKey, 3600, function () use ($key, $locale, $fallbackLocale) {
                $result = DB::table('translations')
                    ->where('key', $key)
                    ->where('locale', $locale)
                    ->whereNull('deleted_at')
                    ->value('value');

                if (!$result && $locale !== $fallbackLocale) {
                    $result = DB::table('translations')
                        ->where('key', $key)
                        ->where('locale', $fallbackLocale)
                        ->whereNull('deleted_at')
                        ->value('value');
                }

                return $result;
            });

            if (!$translation) {
                Log::notice("Missing translation: {$key} for locale: {$locale}");
                return ucfirst(str_replace(['_', '.'], ' ', $key));
            }

            if (!empty($replace)) {
                foreach ($replace as $search => $replacement) {
                    $translation = str_replace(":{$search}", $replacement, $translation);
                }
            }

            return $translation;

        } catch (\Exception $e) {
            Log::error("Translation error: " . $e->getMessage());
            return ucfirst(str_replace(['_', '.'], ' ', $key ?? ''));
        }
    }
}


// if (!function_exists('translate_inc')) {
//     /**
//      * Simple translation function
//      * 
//      * @param string $key Translation key
//      * @param array $replace Variables to replace
//      * @param string|null $locale Target language
//      * @return string Translated text
//      */
//     function translate_inc(string $key, array $replace = [], ?string $locale = null): string
//     {
//         try {
//             // Get current locale
//             $locale = $locale ?? app()->getLocale();
//             $fallbackLocale = config('app.fallback_locale', 'ar');
            
//             // Create cache key
//             $cacheKey = "trans_inc_{$locale}_{$key}";
            
//             // Try to get translation from cache/database
//             $translation = Cache::remember($cacheKey, 3600, function () use ($key, $locale, $fallbackLocale) {
//                 // Try current locale first
//                 $result = DB::table('translations')
//                     ->where('key', $key)
//                     ->where('locale', $locale)
//                     ->whereNull('deleted_at')
//                     ->value('value');
                
//                 // If not found, try fallback locale
//                 if (!$result && $locale !== $fallbackLocale) {
//                     $result = DB::table('translations')
//                         ->where('key', $key)
//                         ->where('locale', $fallbackLocale)
//                         ->whereNull('deleted_at')
//                         ->value('value');
//                 }
                
//                 return $result;
//             });
            
//             // If no translation found, return formatted key
//             if (!$translation) {
//                 Log::notice("Missing translation: {$key} for locale: {$locale}");
//                 return ucfirst(str_replace(['_', '.'], ' ', $key));
//             }
            
//             // Apply replacements
//             if (!empty($replace)) {
//                 foreach ($replace as $search => $replacement) {
//                     $translation = str_replace(":{$search}", $replacement, $translation);
//                 }
//             }
            
//             return $translation;
            
//         } catch (\Exception $e) {
//             Log::error("Translation error: " . $e->getMessage());
//             return ucfirst(str_replace(['_', '.'], ' ', $key));
//         }
//     }
// }


if (!function_exists('full_setting')) {
    /**
     * Get a full setting value or all settings.
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function full_setting(?string $key = null, $default = null)
    {
        // Cache settings to avoid multiple DB hits
        static $settings;

        if (!$settings) {
            $settings = FullSettings::first(); // Assuming only one row exists
        }

        if (is_null($key)) {
            return $settings;
        }

        $value = $settings->{$key} ?? $default;

        // If array/object, convert to string safely
        if (is_array($value) || is_object($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return $value;
    }
}



 
 


if (!function_exists('make_slug')) {
    function make_slug($string)
    {
        return Str::slug($string);
    }
}


 
if (!function_exists('get_highlight_section_by_key')) {
    /**
     * Get a highlight section and its related active items by key.
     *
     * @param string $key The unique key of the highlight section (e.g., 'hero_section')
     * @param bool $onlyActive Whether to include only active sections/items (default: true)
     * @return \App\Models\HighlightSection|null
     */
    function get_highlight_section_by_key(string $key, bool $onlyActive = true)
    {
        $query = HighlightSection::query()
            ->with(['items' => function ($q) use ($onlyActive) {
                if ($onlyActive) {
                    $q->where('is_active', true);
                }
                $q->orderBy('order', 'asc');
            }])
            ->where('key', $key);

        if ($onlyActive) {
            $query->where('status', true);
        }

        return $query->first();
    }
}

if (!function_exists('wallet_transaction')) {
    /**
     * Create a new wallet transaction record.
     *
     * @param int $userId
     * @param float $amount Positive for deposit, negative for deduction
     * @param string $type One of: deposit, withdrawal, purchase, refund, bonus, penalty, transfer_in, transfer_out, adjustment, other
     * @param string|null $description Optional description
     * @param string $info One of: wallet, card, other, bank
     * @param string $status approved|pending|cancelled (default: pending)
     * @return \App\Models\WalletTransaction
     */
    function wallet_transaction(
        int $userId,
        float $amount,
        string $type = 'other',
        ?string $description = null,
        string $info = 'wallet',
        string $status = 'pending'
    ) {
        return WalletTransaction::create([
            'user_id'     => $userId,
            'amount'      => $amount,
            'type'        => $type,
            'description' => $description,
            'info'        => $info,
            'status'      => $status,
        ]);
    }
}

// PaymentIntegration


if (!function_exists('get_take_PaymentIntegration')) {
    /**
     * Get a limited number of published PaymentIntegration in random order.
     *
     * @param int $take Number of PaymentIntegration to retrieve (default: 6)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_take_PaymentIntegration($take = 6)
    {
        $PaymentIntegration = PaymentIntegration::query()
            ->where('is_active', true)
            ->get();

        return $PaymentIntegration;
    }
}

//  InstitutionalWork

if (!function_exists('get_take_InstitutionalWork')) {
    /**
     * Get a limited number of active InstitutionalWork records in random order.
     *
     * @param int|null $take Number of InstitutionalWork to retrieve (if null, get all)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_take_InstitutionalWork($take = null)
    {
        $query = InstitutionalWork::query()
            ->where('is_active', true)
            ->inRandomOrder();

        // If $take is provided, limit the results
        if (!is_null($take)) {
            $query->take($take);
        }

        return $query->get();
    }
}


// get_highlight_section

// if (!function_exists('get_all_highlight_section')) {
//     /**
//      * Get highlight section by key with its items
//      * 
//      * @param string|null $key Section key (e.g., 'hero', 'features', 'statistics')
//      * @param string|null $locale Language locale (e.g., 'ar', 'en')
//      * @param bool $activeOnly Return only active sections/items
//      * @return object|array|null Single section object or all sections array
//      */
//     function get_all_highlight_section(?string $key = null, ?string $locale = null, bool $activeOnly = true)
//     {
 
 
 
 
 
//     }
// }