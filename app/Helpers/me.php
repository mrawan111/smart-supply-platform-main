<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use App\Models\{Activity,Question};
use App\Models\{Language, Currency, Country,City,JobOffer,PrivacyPolicy,WorkTime};
use Illuminate\Support\Facades\DB;
// if (!function_exists('logActivity')) {
//     /**
//      * سجل نشاط المستخدم
//      *
//      * @param string $type  نوع النشاط (مثلاً: course, user, system)
//      * @param string $action  الإجراء (مثلاً: created, updated, deleted)
//      * @param array  $data بيانات إضافية
//      */
//     function logActivity(string $type, string $action, array $data = [])
//     {
//         // أضف الـ IP و User Agent داخل الـ data
//         $data['ip'] = Request::ip();
//         $data['user_agent'] = Request::header('User-Agent');

//         ActivityLog::create([
//             'type'    => $type,
//             'action'  => $action,
//             'user_id' => Auth::id(),
//             'data'    => $data,
//         ]);
//     }
// }
//  
 
if (!function_exists('logActivity')) {

    /**
     * Log user activity
     *
     * @param string $action        Action name (e.g., login, order_created, deleted)
     * @param string|null $description Optional description
     * @param array $data           Extra JSON data
     */
    function logActivity(string $action, ?string $description = null, array $data = [])
    {
        Activity::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'description' => $description,
            'ip'          => Request::ip(),
            'data'        => array_merge($data, [
                'user_agent' => Request::header('User-Agent'),
            ]),
        ]);
    }
}

if (!function_exists('url_storage')) {
    /**
     * Generate a full URL for the storage path
     *
     * Example: url_storage('images/file.jpg')
     * Output: https://yourdomain.com/storage/images/file.jpg
     */
    function url_storage($path = '')
    {
        return asset('storage/' . ltrim($path, '/'));
    }
}

if (!function_exists('youtube_video_id')) {
    /**
     * Extract YouTube video ID from a given URL.
     *
     * @param  string|null  $url
     * @return string|null
     *
     * Example:
     * youtube_video_id('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
     * -> 'dQw4w9WgXcQ'
     *
     * youtube_video_id('https://youtu.be/dQw4w9WgXcQ')
     * -> 'dQw4w9WgXcQ'
     */
    function youtube_video_id($url = null)
    {
        if (!$url) {
            return null;
        }

        // Match typical YouTube URL patterns
        if (preg_match('/(?:v=|\/)([a-zA-Z0-9_-]{11})(?:\?|&|$)/', $url, $matches)) {
            return $matches[1] ?? null;
        }

        return null;
    }
}

// JobOffer
if (!function_exists('all_job_offers')) {
    function all_job_offers($take = null, $orderBy = 'created_at', $direction = 'desc')
    {
        $query = JobOffer::query()
            ->where('is_active', 1)
            ->orderBy($orderBy, $direction);

        if (!is_null($take)) {
            $query->take($take);
        }

        return $query->get();
    }
}

if (!function_exists('round_price')) {
    function round_price($price, $precision = 2)
    {
        return round((float) $price, $precision);
    }
}

// Question


if (!function_exists('all_questions')) {

    function all_questions()
    {
        return Question::where('is_active', 1)->get();
    }
}

if (!function_exists('get_full_currencies')) {
    /**
     * إرجاع عملة واحدة حسب المعرف أو جميع العملات النشطة.
     *
     * @param int|null $id
     * @return array|mixed|null
     */
    function get_full_currencies($id = null)
    {
        $query = Currency::active();

        if ($id) {
            $currency = $query->find($id);

            if (!$currency) return null;

            return [
                'id'            => $currency->id,
                'code'          => $currency->code,
                'name'          => $currency->getLocalizedName(),
                'countries'     => $currency->getLocalizedCountries(),
                'exchange_rate' => $currency->exchange_rate,
                'symbol'        => $currency->symbol,
                'decimal_places' => $currency->decimal_places,
                'is_major'      => $currency->is_major,
                'is_crypto'     => $currency->is_crypto,
            ];
        }

        return $query->get()
            ->map(function (Currency $currency) {
                return [
                    'id'            => $currency->id,
                    'code'          => $currency->code,
                    'name'          => $currency->getLocalizedName(),
                    'countries'     => $currency->getLocalizedCountries(),
                    'exchange_rate' => $currency->exchange_rate,
                    'symbol'        => $currency->symbol,
                    'decimal_places' => $currency->decimal_places,
                    'is_major'      => $currency->is_major,
                    'is_crypto'     => $currency->is_crypto,
                ];
            })
            ->toArray();
    }
}

if (!function_exists('get_full_countries')) {
    /**
     * إرجاع دولة واحدة حسب المعرف أو جميع الدول النشطة.
     *
     * @param int|null $id
     * @return array|mixed|null
     */
    function get_full_countries($id = null)
    {
        $query = Country::active();

        if ($id) {
            $country = $query->find($id);

            if (!$country) return null;

            return [
                'id'        => $country->id,
                'code'      => $country->code,
                'currency'  => $country->currency,
                'latitude'  => $country->latitude,
                'longitude' => $country->longitude,
                'name'      => $country->getLocalizedName(),
                'des'       => $country->getLocalizedDescription(),
                'flag_url'  => $country->flag_url,
            ];
        }

        return $query->get()
            ->map(function (Country $country) {
                return [
                    'id'        => $country->id,
                    'code'      => $country->code,
                    'currency'  => $country->currency,
                    'latitude'  => $country->latitude,
                    'longitude' => $country->longitude,
                    'name'      => $country->getLocalizedName(),
                    'des'       => $country->getLocalizedDescription(),
                    'flag_url'  => $country->flag_url,
                ];
            })
            ->toArray();
    }
}

// City
 
if (!function_exists('get_full_cities')) {
    /**
     * إرجاع مدينة واحدة حسب المعرف، أو جميع المدن النشطة، أو حسب الدولة.
     *
     * @param int|null $id المعرف الخاص بالمدينة
     * @param int|null $countryId معرف الدولة
     * @return array|mixed|null
     */
    function get_full_cities($id = null, $countryId = null)
    {
        $query = City::with('country')->where('status', true);

        if ($id) {
            $city = $query->find($id);

            if (!$city) return null;

            return [
                'id'           => $city->id,
                'country_id'   => $city->country_id,
                'country_name' => localize($city->country?->name),
                'latitude'     => $city->latitude,
                'longitude'    => $city->longitude,
                'population'   => $city->population,
                'area'         => $city->area,
                'time_zone'    => $city->time_zone,
                'is_capital'   => $city->is_capital,
                'name'         => localize($city->name),
                'region'       => localize($city->region),
            ];
        }

        // Filter by country_id if provided
        if ($countryId) {
            $query->where('country_id', $countryId);
        }

        return $query->get()
            ->map(function (City $city) {
                return [
                    'id'           => $city->id,
                    'country_id'   => $city->country_id,
                     'country_name' => localize($city->country?->name),
                    'latitude'     => $city->latitude,
                    'longitude'    => $city->longitude,
                    'population'   => $city->population,
                    'area'         => $city->area,
                    'time_zone'    => $city->time_zone,
                    'is_capital'   => $city->is_capital,
                    'name'         => localize($city->name),
                    'region'       => localize($city->region),
                ];
            })
            ->toArray();
    }
}


if (!function_exists('get_full_languages')) {
    /**
     * إرجاع لغة واحدة حسب المعرف أو جميع اللغات النشطة.
     *
     * @param int|null $id
     * @return array|mixed|null
     */
    function get_full_languages($id = null)
    {
        $query = Language::active();

        if ($id) {
            $language = $query->find($id);

            if (!$language) return null;

            return [
                'id'     => $language->id,
                'locale' => $language->locale,
                'name'   => $language->name,
                'logo'   => $language->logo,
                'icon'   => $language->icon,
                'desc'   => $language->desc,
            ];
        }

        return $query->get()
            ->map(function (Language $language) {
                return [
                    'id'     => $language->id,
                    'locale' => $language->locale,
                    'name'   => $language->name,
                    'logo'   => $language->logo,
                    'icon'   => $language->icon,
                    'desc'   => $language->desc,
                ];
            })
            ->toArray();
    }
}

if (!function_exists('current_currency')) {
    /**
     * Get current currency
     *
     * @return Currency|null
     */
    function current_currency()
    {
        $currencyCode = session('currency', config('app.currency', 'USD'));
        return Currency::getByCode($currencyCode);
    }
}

if (!function_exists('current_language')) {
    /**
     * Get current language
     *
     * @return Language|null
     */
    function current_language()
    {
        $locale = app()->getLocale();
        return Language::getByLocale($locale);
    }
}

// if (!function_calls('format_currency')) {
//     /**
//      * Format amount with current currency
//      *
//      * @param float $amount
//      * @param string|null $currencyCode
//      * @return string
//      */
//     function format_currency($amount, $currencyCode = null)
//     {
//         $currency = $currencyCode 
//             ? Currency::getByCode($currencyCode) 
//             : current_currency();

//         if (!$currency) {
//             return number_format($amount, 2);
//         }

//         return $currency->formatAmount($amount);
//     }
// }

if (!function_exists('convert_currency')) {
    /**
     * Convert amount between currencies
     *
     * @param float $amount
     * @param string $fromCurrency
     * @param string $toCurrency
     * @return float
     */
    function convert_currency($amount, $fromCurrency, $toCurrency)
    {
        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        $from = Currency::getByCode($fromCurrency);
        $to = Currency::getByCode($toCurrency);

        if (!$from || !$to) {
            return $amount;
        }

        // Convert to USD first, then to target currency
        $usdAmount = $from->convertToUSD($amount);
        return $to->convertFromUSD($usdAmount);
    }
}

if (!function_exists('get_flag_url')) {
    /**
     * Get flag URL for country
     *
     * @param string $countryCode
     * @return string|null
     */
    function get_flag_url($countryCode)
    {
        $country = Country::getByCode($countryCode);
        return $country ? $country->flag_url : null;
    }
}




// 
 
if (!function_exists('get_highlight_section')) {
    /**
     * Get highlight section by key with its items
     * 
     * @param string|null $key Section key (e.g., 'hero', 'features', 'statistics')
     * @param string|null $locale Language locale (e.g., 'ar', 'en')
     * @param bool $activeOnly Return only active sections/items
     * @return object|array|null Single section object or all sections array
     */
    function get_highlight_section(?string $key = null, ?string $locale = null, bool $activeOnly = true)
    {
        try {
            $locale = $locale ?? app()->getLocale();
            
            $query = DB::table('highlight_sections')
                ->select([
                    'highlight_sections.*',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"{$locale}\"')) as title_localized"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(subtitle, '$.\"{$locale}\"')) as subtitle_localized"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.\"{$locale}\"')) as description_localized")
                ]);

            if ($activeOnly) {
                $query->where('highlight_sections.status', 1);
            }

            // If key is provided, get single section with items
            if ($key) {
                $section = $query->where('highlight_sections.key', $key)->first();
                
                if (!$section) {
                    return null;
                }

                // Get items for this section
                $itemsQuery = DB::table('highlight_section_items')
                    ->select([
                        'highlight_section_items.*',
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"{$locale}\"')) as title_localized"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(subtitle, '$.\"{$locale}\"')) as subtitle_localized"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.\"{$locale}\"')) as description_localized")
                    ])
                    ->where('section_id', $section->id);

                if ($activeOnly) {
                    $itemsQuery->where('is_active', 1);
                }

                $section->items = $itemsQuery
                    ->orderBy('order', 'asc')
                    ->get()
                    ->map(function ($item) {
                        // Decode JSON fields
                        $item->title_json = json_decode($item->title, true);
                        $item->subtitle_json = json_decode($item->subtitle, true);
                        $item->description_json = json_decode($item->description, true);
                        $item->meta_json = json_decode($item->meta, true);
                        return $item;
                    });

                // Decode JSON fields for section
                $section->title_json = json_decode($section->title, true);
                $section->subtitle_json = json_decode($section->subtitle, true);
                $section->description_json = json_decode($section->description, true);

                return $section;
            }

            // If no key provided, return all sections
            return $query
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($section) use ($locale, $activeOnly) {
                    // Get items for each section
                    $itemsQuery = DB::table('highlight_section_items')
                        ->select([
                            'highlight_section_items.*',
                            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"{$locale}\"')) as title_localized"),
                            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(subtitle, '$.\"{$locale}\"')) as subtitle_localized"),
                            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.\"{$locale}\"')) as description_localized")
                        ])
                        ->where('section_id', $section->id);

                    if ($activeOnly) {
                        $itemsQuery->where('is_active', 1);
                    }

                    $section->items = $itemsQuery
                        ->orderBy('order', 'asc')
                        ->get()
                        ->map(function ($item) {
                            $item->title_json = json_decode($item->title, true);
                            $item->subtitle_json = json_decode($item->subtitle, true);
                            $item->description_json = json_decode($item->description, true);
                            $item->meta_json = json_decode($item->meta, true);
                            return $item;
                        });

                    // Decode JSON fields
                    $section->title_json = json_decode($section->title, true);
                    $section->subtitle_json = json_decode($section->subtitle, true);
                    $section->description_json = json_decode($section->description, true);

                    return $section;
                });

        } catch (\Exception $e) {
            \Log::error('Error fetching highlight section: ' . $e->getMessage());
            return $key ? null : collect([]);
        }
    }
}

if (!function_exists('get_highlight_section_items')) {
    /**
     * Get items for a specific section by key
     * 
     * @param string $sectionKey Section key
     * @param string|null $locale Language locale
     * @param bool $activeOnly Return only active items
     * @return \Illuminate\Support\Collection
     */
    function get_highlight_section_items(string $sectionKey, ?string $locale = null, bool $activeOnly = true)
    {
        try {
            $locale = $locale ?? app()->getLocale();
            
            $section = DB::table('highlight_sections')
                ->where('key', $sectionKey)
                ->where('status', 1)
                ->first();

            if (!$section) {
                return collect([]);
            }

            $query = DB::table('highlight_section_items')
                ->select([
                    'highlight_section_items.*',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"{$locale}\"')) as title_localized"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(subtitle, '$.\"{$locale}\"')) as subtitle_localized"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.\"{$locale}\"')) as description_localized")
                ])
                ->where('section_id', $section->id);

            if ($activeOnly) {
                $query->where('is_active', 1);
            }

            return $query
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($item) {
                    $item->title_json = json_decode($item->title, true);
                    $item->subtitle_json = json_decode($item->subtitle, true);
                    $item->description_json = json_decode($item->description, true);
                    $item->meta_json = json_decode($item->meta, true);
                    return $item;
                });

        } catch (\Exception $e) {
            \Log::error('Error fetching highlight section items: ' . $e->getMessage());
            return collect([]);
        }
    }
}





// Get single section with items
// $heroSection = get_highlight_section('hero');
// echo $heroSection->title_localized; // Localized title
// echo $heroSection->title_json['ar']; // Access specific language
// foreach ($heroSection->items as $item) {
//     echo $item->title_localized;
//     echo $item->meta_json['icon']; // Access meta data
// }

// // Get all sections
// $allSections = get_highlight_section();
// foreach ($allSections as $section) {
//     echo $section->key;
//     echo $section->items->count();
// }

// // Get section in specific locale
// $featuresEn = get_highlight_section('features', 'en');

// // Get only items for a section
// $statisticsItems = get_highlight_section_items('statistics');

// // Include inactive sections/items
// $allHeroData = get_highlight_section('hero', 'ar', false);




if (!function_exists('privacy_type')) {
    /**
     * Get default policy and info page types as a simple list.
     *
     * @return array
     */
    function privacy_type()
    {
        return [
            'privacy-policy',
            'terms-and-conditions',
            'refund-policy',
            'shipping-policy',
            'cancellation-policy',
            'cookies-policy',
            'payment-policy',
            // 'faq',
            // 'about-us',
            // 'contact-info',
            // 'other',
        ];
    }
}




// if (!function_exists('latest_privacy_pages')) {
//     /**
//      * Get latest active privacy/policy pages.
//      *
//      * @param int|null $limit  Number of pages to retrieve. Null = all.
//      * @return \Illuminate\Database\Eloquent\Collection
//      */
//     function latest_privacy_pages(int $limit = null)
//     {
//         $query =  PrivacyPolicy::where('is_active', 1)
//             ->orderBy('created_at', 'desc');

//         return $limit ? $query->take($limit)->get() : $query->get();
//     }
// }
 

if (!function_exists('get_work_times')) {
    /**
     * Get active work times ordered by day.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_work_times()
    {
        return WorkTime::active()->ordered()->get();
    }
}

if (!function_exists('format_work_time')) {
    /**
     * Format work time for display based on locale.
     *
     * @param WrkTime $workTime
     * @param string|null $locale
     * @return string
     */
    function format_work_time($workTime, $locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        if ($workTime->is_closed) {
            return $locale === 'ar' ? 'مغلق' : 'Closed';
        }

        if ($locale === 'ar') {
            $openTime = \Carbon\Carbon::parse($workTime->open_time)->format('h:i');
            $closeTime = \Carbon\Carbon::parse($workTime->close_time)->format('h:i');
            $openPeriod = \Carbon\Carbon::parse($workTime->open_time)->format('A') === 'AM' ? 'ص' : 'م';
            $closePeriod = \Carbon\Carbon::parse($workTime->close_time)->format('A') === 'AM' ? 'ص' : 'م';

            return "{$openTime} {$openPeriod} - {$closeTime} {$closePeriod}";
        }

        return \Carbon\Carbon::parse($workTime->open_time)->format('h:i A') . ' - ' . 
               \Carbon\Carbon::parse($workTime->close_time)->format('h:i A');
    }
}

if (!function_exists('get_work_day_name')) {
    /**
     * Get work day name based on locale.
     *
     * @param WrkTime $workTime
     * @param string|null $locale
     * @return string
     */
    function get_work_day_name($workTime, $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $locale === 'ar' ? $workTime->day_ar : $workTime->day_en;
    }
}

if (!function_exists('is_currently_open')) {
    /**
     * Check if business is currently open.
     *
     * @return bool
     */
    function is_currently_open()
    {
        $now = now();
        $currentDay = $now->format('l'); // Monday, Tuesday, etc.
        
        $workTime = WorkTime::active()
            ->where('day_en', $currentDay)
            ->first();

        if (!$workTime || $workTime->is_closed) {
            return false;
        }

        $currentTime = $now->format('H:i:s');
        return $currentTime >= $workTime->open_time && $currentTime <= $workTime->close_time;
    }
}