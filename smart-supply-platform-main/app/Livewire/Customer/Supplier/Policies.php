<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;
use App\Models\OrganizationPolicy;
use Illuminate\Support\Collection;

class Policies extends Component
{
    public $organization_id;
    public Collection $policies;

    public function mount()
    {
        $this->loadPolicies();
    }

    public function loadPolicies()
    {
        // Get all active and published policies for this organization
        $this->policies = OrganizationPolicy::where('organization_id', $this->organization_id)
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderByRaw("FIELD(doc_type, 'delivery', 'return_exchange', 'warranty', 'payment_methods')")
            ->get();
    }

    public function getPolicyIcon($docType)
    {
        $icons = [
            'delivery' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
            </svg>',
            'return_exchange' => '<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>',
            'warranty' => '<svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>',
            'payment_methods' => '<svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>',
        ];

        return $icons[$docType] ?? '<svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>';
    }

    public function getPolicyColor($docType)
    {
        $colors = [
            'delivery' => 'blue',
            'return_exchange' => 'green',
            'warranty' => 'purple',
            'payment_methods' => 'orange',
        ];

        return $colors[$docType] ?? 'gray';
    }

    public function render()
    {
        return view('livewire.customer.supplier.policies');
    }
}