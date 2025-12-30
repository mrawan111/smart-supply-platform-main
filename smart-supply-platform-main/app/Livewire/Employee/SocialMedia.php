<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\OrganizationSocialMedia;

class SocialMedia extends Component
{
    use WithPagination;

    public $social_id;
    public $platform;
    public $url;
    public $username;
    public $display_name;
    public $followers_count = 0;
    public $is_verified = false;
    public $is_public = true;
    public $sort_order = 0;
    public $organization_id;
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    public $platforms = [
        'facebook' => ['icon' => '📘', 'color' => 'blue'],
        'twitter' => ['icon' => '🐦', 'color' => 'sky'],
        'instagram' => ['icon' => '📷', 'color' => 'pink'],
        'linkedin' => ['icon' => '💼', 'color' => 'blue'],
        'youtube' => ['icon' => '📹', 'color' => 'red'],
        'whatsapp' => ['icon' => '💬', 'color' => 'green'],
        'tiktok' => ['icon' => '🎵', 'color' => 'slate'],
        'snapchat' => ['icon' => '👻', 'color' => 'yellow'],
        'telegram' => ['icon' => '✈️', 'color' => 'blue'],
        'pinterest' => ['icon' => '📌', 'color' => 'red'],
    ];

    protected function rules()
    {
        $platformRule = $this->isEdit 
            ? 'required|in:facebook,twitter,instagram,linkedin,youtube,whatsapp,tiktok,snapchat,telegram,pinterest'
            : 'required|in:facebook,twitter,instagram,linkedin,youtube,whatsapp,tiktok,snapchat,telegram,pinterest|unique:organization_social_media,platform,NULL,id,organization_id,' . $this->organization_id;

        return [
            'platform' => $platformRule,
            'url' => 'required|url|max:255',
            'username' => 'nullable|string|max:255',
            'display_name' => 'nullable|string|max:255',
            'followers_count' => 'nullable|integer|min:0',
            'is_verified' => 'boolean',
            'is_public' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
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
        $this->social_id = null;
        $this->platform = '';
        $this->url = '';
        $this->username = '';
        $this->display_name = '';
        $this->followers_count = 0;
        $this->is_verified = false;
        $this->is_public = true;
        $this->sort_order = 0;
    }

    public function store()
    {
        $this->validate();

        if (!$this->organization_id) {
            session()->flash('error', translate_inc('organization_not_found'));
            return;
        }

        OrganizationSocialMedia::create([
            'organization_id' => $this->organization_id,
            'platform' => $this->platform,
            'url' => $this->url,
            'username' => $this->username,
            'display_name' => $this->display_name,
            'followers_count' => $this->followers_count ?? 0,
            'is_verified' => $this->is_verified,
            'is_public' => $this->is_public,
            'sort_order' => $this->sort_order ?? 0,
        ]);

        session()->flash('message', translate_inc('social_media_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $social = OrganizationSocialMedia::findOrFail($id);
        
        $this->social_id = $social->id;
        $this->platform = $social->platform;
        $this->url = $social->url;
        $this->username = $social->username;
        $this->display_name = $social->display_name;
        $this->followers_count = $social->followers_count;
        $this->is_verified = $social->is_verified;
        $this->is_public = $social->is_public;
        $this->sort_order = $social->sort_order;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $social = OrganizationSocialMedia::findOrFail($this->social_id);
        
        $social->update([
            'url' => $this->url,
            'username' => $this->username,
            'display_name' => $this->display_name,
            'followers_count' => $this->followers_count ?? 0,
            'is_verified' => $this->is_verified,
            'is_public' => $this->is_public,
            'sort_order' => $this->sort_order ?? 0,
        ]);

        session()->flash('message', translate_inc('social_media_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        OrganizationSocialMedia::findOrFail($id)->delete();
        session()->flash('message', translate_inc('social_media_deleted_successfully'));
    }

    public function togglePublic($id)
    {
        $social = OrganizationSocialMedia::findOrFail($id);
        $social->update(['is_public' => !$social->is_public]);
        session()->flash('message', translate_inc('social_media_visibility_updated'));
    }

    public function render()
    {
        $socialMedia = collect();

        if ($this->organization_id) {
            $socialMedia = OrganizationSocialMedia::where('organization_id', $this->organization_id)
                ->when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('platform', 'like', '%' . $this->search . '%')
                          ->orWhere('username', 'like', '%' . $this->search . '%')
                          ->orWhere('display_name', 'like', '%' . $this->search . '%')
                          ->orWhere('url', 'like', '%' . $this->search . '%');
                    });
                })
                ->orderBy('sort_order')
                ->latest()
                ->paginate(10);
        }
        
        return view('livewire.employee.social-media', [
            'socialMedia' => $socialMedia,
            'platforms' => $this->platforms,
        ])->layout('components.layouts.employee');
    }
}