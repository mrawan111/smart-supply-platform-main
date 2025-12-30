<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\OrganizationPolicy;

class Policies extends Component
{
    use WithPagination;

    public $policy_id;
    public $title_ar;
    public $title_en;
    public $content_ar;
    public $content_en;
    public $icon;
    public $doc_type = 'privacy';
    public $is_published = false;
    public $is_active = true;
    public $organization_id;
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'icon' => 'nullable|string',
            'doc_type' => 'required|in:privacy,terms,cookie,support,delivery,return_exchange,warranty,payment_methods',
            'is_published' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $userOrg = get_user_organization(auth()->user()->id);
        $this->organization_id = $userOrg->organization_id ?? null;
    }

    public function openModal()
    {
        $this->resetFields();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
        $this->resetValidation();
    }

    public function resetFields()
    {
        $this->policy_id = null;
        $this->title_ar = '';
        $this->title_en = '';
        $this->content_ar = '';
        $this->content_en = '';
        $this->icon = '';
        $this->doc_type = 'privacy';
        $this->is_published = false;
        $this->is_active = true;
    }

    public function store()
    {
        $this->validate();

        if (!$this->organization_id) {
            session()->flash('error', translate_inc('organization_not_found'));
            return;
        }

        $policy = OrganizationPolicy::create([
            'organization_id' => $this->organization_id,
            'title' => [
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ],
            'content' => [
                'ar' => $this->content_ar,
                'en' => $this->content_en,
            ],
            'icon' => $this->icon,
            'doc_type' => $this->doc_type,
            'is_published' => $this->is_published,
            'is_active' => $this->is_active,
            'published_at' => $this->is_published ? now() : null,
            'published_by' => $this->is_published ? auth()->id() : null,
        ]);

        session()->flash('message', translate_inc('policy_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $policy = OrganizationPolicy::findOrFail($id);
        
        $this->policy_id = $policy->id;
        $this->title_ar = $policy->title['ar'] ?? '';
        $this->title_en = $policy->title['en'] ?? '';
        $this->content_ar = $policy->content['ar'] ?? '';
        $this->content_en = $policy->content['en'] ?? '';
        $this->icon = $policy->icon;
        $this->doc_type = $policy->doc_type;
        $this->is_published = $policy->is_published;
        $this->is_active = $policy->is_active;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $policy = OrganizationPolicy::findOrFail($this->policy_id);
        
        $policy->update([
            'title' => [
                'ar' => $this->title_ar,
                'en' => $this->title_en,
            ],
            'content' => [
                'ar' => $this->content_ar,
                'en' => $this->content_en,
            ],
            'icon' => $this->icon,
            'doc_type' => $this->doc_type,
            'is_published' => $this->is_published,
            'is_active' => $this->is_active,
            'published_at' => $this->is_published && !$policy->published_at ? now() : $policy->published_at,
            'published_by' => $this->is_published && !$policy->published_by ? auth()->id() : $policy->published_by,
        ]);

        session()->flash('message', translate_inc('policy_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        OrganizationPolicy::findOrFail($id)->delete();
        session()->flash('message', translate_inc('policy_deleted_successfully'));
    }

    public function togglePublish($id)
    {
        $policy = OrganizationPolicy::findOrFail($id);
        $policy->update([
            'is_published' => !$policy->is_published,
            'published_at' => !$policy->is_published ? now() : $policy->published_at,
            'published_by' => !$policy->is_published ? auth()->id() : $policy->published_by,
        ]);
        
        session()->flash('message', translate_inc('policy_status_updated'));
    }

    public function render()
    {
        $policies = collect();

        if ($this->organization_id) {
            $policies = OrganizationPolicy::where('organization_id', $this->organization_id)
                ->when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('title->ar', 'like', '%' . $this->search . '%')
                          ->orWhere('title->en', 'like', '%' . $this->search . '%')
                          ->orWhere('doc_type', 'like', '%' . $this->search . '%');
                    });
                })
                ->latest()
                ->paginate(10);
        }
        
        return view('livewire.employee.policies', [
            'policies' => $policies,
        ])->layout('components.layouts.employee');
    }
}