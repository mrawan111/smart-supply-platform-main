<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\PrivacyPolicy;

class PrivacyPolicie extends Component
{
    public $type;
    
    public $all_types = [
        'faq',
        'privacy-policy',
        'terms-and-conditions',
        'refund-policy',
        'shipping-policy',
        'cancellation-policy',
        'cookies-policy',
        'payment-policy',
    ];
    
    public $list_privacy_list = [];

    // Configuration for each type
    public $typeConfig = [
        'faq' => [
            'icon' => '💡',
            'title' => 'الأسئلة الشائعة',
            'description' => 'نجيب على أكثر الأسئلة شيوعاً لمساعدتك في استخدام المنصة بكفاءة'
        ],
        'privacy-policy' => [
            'icon' => '🔒',
            'title' => 'سياسة الخصوصية',
            'description' => 'نلتزم بحماية خصوصيتك وبياناتك الشخصية'
        ],
        'terms-and-conditions' => [
            'icon' => '📋',
            'title' => 'الشروط والأحكام',
            'description' => 'الشروط القانونية لاستخدام المنصة'
        ],
        'refund-policy' => [
            'icon' => '💰',
            'title' => 'سياسة الاسترداد',
            'description' => 'تعرف على سياسة استرداد الأموال والضمانات'
        ],
        'shipping-policy' => [
            'icon' => '🚚',
            'title' => 'سياسة الشحن',
            'description' => 'معلومات عن الشحن والتوصيل والمواعيد'
        ],
        'cancellation-policy' => [
            'icon' => '❌',
            'title' => 'سياسة الإلغاء',
            'description' => 'شروط وأحكام إلغاء الطلبات'
        ],
        'cookies-policy' => [
            'icon' => '🍪',
            'title' => 'سياسة ملفات الارتباط',
            'description' => 'كيف نستخدم ملفات تعريف الارتباط (Cookies)'
        ],
        'payment-policy' => [
            'icon' => '💳',
            'title' => 'سياسة الدفع',
            'description' => 'طرق الدفع المتاحة وسياسة الأمان'
        ],
    ];

    public function mount()
    {
        // Validate type
        if (!in_array($this->type, $this->all_types)) {
            $this->type = 'privacy-policy';
        }

        $this->loadPolicyData();
    }

    public function loadPolicyData()
    {
        $this->list_privacy_list = PrivacyPolicy::where([
            'is_active' => 1,
            'type' => $this->type
        ])
        ->orderBy('created_at', 'desc')
        ->get();
    }

    public function changeType($newType)
    {
        if (in_array($newType, $this->all_types)) {
            $this->type = $newType;
            $this->loadPolicyData();
        }
    }

    public function getCurrentConfig()
    {
        return $this->typeConfig[$this->type] ?? [
            'icon' => '📄',
            'title' => 'محتوى',
            'description' => 'معلومات إضافية'
        ];
    }

    public function render()
    {
        return view('livewire.front.privacy-policie', [
            'currentConfig' => $this->getCurrentConfig()
        ]);
    }
}