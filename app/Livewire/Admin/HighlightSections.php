<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Organization;
use App\Models\OrganizationHighlightSection;
use App\Models\OrganizationHighlightSectionItem;

class HighlightSections extends Component
{
    use WithPagination, WithFileUploads;

    // Section Properties
    public $section_id;
    public $title;
    public $title_en;
    public $description;
    public $description_en;
    public $icon;
    public $color = '#3B82F6';
    public $type = 'features';
    public $sort_order = 0;
    public $is_active = true;
    public $show_in_header = false;
    public $organization_id;

    // Item Properties
    public $item_id;
    public $selected_section_id;
    public $item_title_ar;
    public $item_title_en;
    public $item_subtitle_ar;
    public $item_subtitle_en;
    public $item_description_ar;
    public $item_description_en;
    public $item_icon;
    public $item_image;
    public $item_value;
    public $item_unit;
    public $item_link;
    public $item_is_active = true;
    public $item_order = 0;
    public $item_position = 'other';

    // UI States
    public $showSectionModal = false;
    public $showItemModal = false;
    public $isEditSection = false;
    public $isEditItem = false;
    public $search = '';
    public $viewMode = 'sections'; // sections or items
    public $activeSection = null;
    
    // Filter by organization
    public $selectedOrgFilter = null;

    protected $paginationTheme = 'tailwind';

    protected function sectionRules()
    {
        return [
            'organization_id' => 'required|exists:organizations,id',
            'title' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'description_en' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => 'required|string|max:20',
            'type' => 'required|in:stats,features,services,about-us,achievements,certifications,our_vision',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'show_in_header' => 'boolean',
        ];
    }

    protected function itemRules()
    {
        return [
            'item_title_ar' => 'required|string|max:255',
            'item_title_en' => 'nullable|string|max:255',
            'item_subtitle_ar' => 'nullable|string|max:255',
            'item_subtitle_en' => 'nullable|string|max:255',
            'item_description_ar' => 'nullable|string',
            'item_description_en' => 'nullable|string',
            'item_icon' => 'nullable|string',
            'item_image' => 'nullable|image|max:2048',
            'item_value' => 'nullable|string|max:50',
            'item_unit' => 'nullable|string|max:100',
            'item_link' => 'nullable|url|max:255',
            'item_is_active' => 'boolean',
            'item_order' => 'nullable|integer|min:0',
            'item_position' => 'required|in:left,center,right,top,bottom,other',
        ];
    }

    public function mount()
    {
        // Set default organization filter to user's organization if exists
        $userOrg = get_user_organization(auth()->user()->id);
        $this->selectedOrgFilter = $userOrg->organization_id ?? null;
    }

    // ==================== SECTION METHODS ====================

    public function openSectionModal()
    {
        $this->resetSectionFields();
        $this->showSectionModal = true;
        $this->isEditSection = false;
    }

    public function closeSectionModal()
    {
        $this->showSectionModal = false;
        $this->resetSectionFields();
        $this->resetValidation();
    }

    public function resetSectionFields()
    {
        $this->section_id = null;
        $this->title = '';
        $this->title_en = '';
        $this->description = '';
        $this->description_en = '';
        $this->icon = '';
        $this->color = '#3B82F6';
        $this->type = 'features';
        $this->sort_order = 0;
        $this->is_active = true;
        $this->show_in_header = false;
        // Keep organization_id from filter or set to null
        $this->organization_id = $this->selectedOrgFilter;
    }

    public function storeSection()
    {
        $this->validate($this->sectionRules());

        OrganizationHighlightSection::create([
            'organization_id' => $this->organization_id,
            'title' => $this->title,
            'title_en' => $this->title_en,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'icon' => $this->icon,
            'color' => $this->color,
            'type' => $this->type,
            'sort_order' => $this->sort_order ?? 0,
            'is_active' => $this->is_active,
            'show_in_header' => $this->show_in_header,
        ]);

        session()->flash('message', translate_inc('section_added_successfully'));
        $this->closeSectionModal();
    }

    public function editSection($id)
    {
        $section = OrganizationHighlightSection::findOrFail($id);
        
        $this->section_id = $section->id;
        $this->organization_id = $section->organization_id;
        $this->title = $section->title;
        $this->title_en = $section->title_en;
        $this->description = $section->description;
        $this->description_en = $section->description_en;
        $this->icon = $section->icon;
        $this->color = $section->color;
        $this->type = $section->type;
        $this->sort_order = $section->sort_order;
        $this->is_active = $section->is_active;
        $this->show_in_header = $section->show_in_header;
        
        $this->showSectionModal = true;
        $this->isEditSection = true;
    }

    public function updateSection()
    {
        $this->validate($this->sectionRules());

        $section = OrganizationHighlightSection::findOrFail($this->section_id);
        
        $section->update([
            'organization_id' => $this->organization_id,
            'title' => $this->title,
            'title_en' => $this->title_en,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'icon' => $this->icon,
            'color' => $this->color,
            'type' => $this->type,
            'sort_order' => $this->sort_order ?? 0,
            'is_active' => $this->is_active,
            'show_in_header' => $this->show_in_header,
        ]);

        session()->flash('message', translate_inc('section_updated_successfully'));
        $this->closeSectionModal();
    }

    public function deleteSection($id)
    {
        OrganizationHighlightSection::findOrFail($id)->delete();
        session()->flash('message', translate_inc('section_deleted_successfully'));
    }

    public function toggleSectionStatus($id)
    {
        $section = OrganizationHighlightSection::findOrFail($id);
        $section->update(['is_active' => !$section->is_active]);
        session()->flash('message', translate_inc('section_status_updated'));
    }

    // ==================== ITEM METHODS ====================

    public function viewSectionItems($sectionId)
    {
        $this->activeSection = OrganizationHighlightSection::findOrFail($sectionId);
        $this->selected_section_id = $sectionId;
        $this->viewMode = 'items';
    }

    public function backToSections()
    {
        $this->viewMode = 'sections';
        $this->activeSection = null;
        $this->selected_section_id = null;
    }

    public function openItemModal($sectionId = null)
    {
        if ($sectionId) {
            $this->selected_section_id = $sectionId;
        }
        
        $this->resetItemFields();
        $this->showItemModal = true;
        $this->isEditItem = false;
    }

    public function closeItemModal()
    {
        $this->showItemModal = false;
        $this->resetItemFields();
        $this->resetValidation();
    }

    public function resetItemFields()
    {
        $this->item_id = null;
        $this->item_title_ar = '';
        $this->item_title_en = '';
        $this->item_subtitle_ar = '';
        $this->item_subtitle_en = '';
        $this->item_description_ar = '';
        $this->item_description_en = '';
        $this->item_icon = '';
        $this->item_image = null;
        $this->item_value = '';
        $this->item_unit = '';
        $this->item_link = '';
        $this->item_is_active = true;
        $this->item_order = 0;
        $this->item_position = 'other';
    }

    public function storeItem()
    {
        $this->validate($this->itemRules());

        if (!$this->selected_section_id) {
            session()->flash('error', translate_inc('section_not_selected'));
            return;
        }

        $imagePath = null;
        if ($this->item_image) {
            $imagePath = $this->item_image->store('highlight-items', 'public');
        }

        OrganizationHighlightSectionItem::create([
            'section_id' => $this->selected_section_id,
            'title' => [
                'ar' => $this->item_title_ar,
                'en' => $this->item_title_en,
            ],
            'subtitle' => [
                'ar' => $this->item_subtitle_ar,
                'en' => $this->item_subtitle_en,
            ],
            'description' => [
                'ar' => $this->item_description_ar,
                'en' => $this->item_description_en,
            ],
            'icon' => $this->item_icon,
            'image' => $imagePath,
            'value' => $this->item_value,
            'unit' => $this->item_unit,
            'link' => $this->item_link,
            'is_active' => $this->item_is_active,
            'order' => $this->item_order ?? 0,
            'position' => $this->item_position,
        ]);

        session()->flash('message', translate_inc('item_added_successfully'));
        $this->closeItemModal();
    }

    public function editItem($id)
    {
        $item = OrganizationHighlightSectionItem::findOrFail($id);
        
        $this->item_id = $item->id;
        $this->selected_section_id = $item->section_id;
        $this->item_title_ar = $item->title['ar'] ?? '';
        $this->item_title_en = $item->title['en'] ?? '';
        $this->item_subtitle_ar = $item->subtitle['ar'] ?? '';
        $this->item_subtitle_en = $item->subtitle['en'] ?? '';
        $this->item_description_ar = $item->description['ar'] ?? '';
        $this->item_description_en = $item->description['en'] ?? '';
        $this->item_icon = $item->icon;
        $this->item_value = $item->value;
        $this->item_unit = $item->unit;
        $this->item_link = $item->link;
        $this->item_is_active = $item->is_active;
        $this->item_order = $item->order;
        $this->item_position = $item->position;
        
        $this->showItemModal = true;
        $this->isEditItem = true;
    }

    public function updateItem()
    {
        $this->validate($this->itemRules());

        $item = OrganizationHighlightSectionItem::findOrFail($this->item_id);
        
        $imagePath = $item->image;
        if ($this->item_image) {
            if ($item->image && \Storage::disk('public')->exists($item->image)) {
                \Storage::disk('public')->delete($item->image);
            }
            $imagePath = $this->item_image->store('highlight-items', 'public');
        }

        $item->update([
            'title' => [
                'ar' => $this->item_title_ar,
                'en' => $this->item_title_en,
            ],
            'subtitle' => [
                'ar' => $this->item_subtitle_ar,
                'en' => $this->item_subtitle_en,
            ],
            'description' => [
                'ar' => $this->item_description_ar,
                'en' => $this->item_description_en,
            ],
            'icon' => $this->item_icon,
            'image' => $imagePath,
            'value' => $this->item_value,
            'unit' => $this->item_unit,
            'link' => $this->item_link,
            'is_active' => $this->item_is_active,
            'order' => $this->item_order ?? 0,
            'position' => $this->item_position,
        ]);

        session()->flash('message', translate_inc('item_updated_successfully'));
        $this->closeItemModal();
    }

    public function deleteItem($id)
    {
        $item = OrganizationHighlightSectionItem::findOrFail($id);
        
        if ($item->image && \Storage::disk('public')->exists($item->image)) {
            \Storage::disk('public')->delete($item->image);
        }
        
        $item->delete();
        session()->flash('message', translate_inc('item_deleted_successfully'));
    }

    public function toggleItemStatus($id)
    {
        $item = OrganizationHighlightSectionItem::findOrFail($id);
        $item->update(['is_active' => !$item->is_active]);
        session()->flash('message', translate_inc('item_status_updated'));
    }

    public function render()
    {
        // Get all organizations for the filter dropdown
        $organizations = Organization::select('id', 'name')
            ->orderBy('name->ar')
            ->get();

        $sections = collect();
        $items = collect();

        if ($this->viewMode === 'sections') {
            $sections = OrganizationHighlightSection::with('organization:id,name')
                ->withCount('items')
                ->when($this->selectedOrgFilter, function($query) {
                    $query->where('organization_id', $this->selectedOrgFilter);
                })
                ->when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('title', 'like', '%' . $this->search . '%')
                          ->orWhere('title_en', 'like', '%' . $this->search . '%')
                          ->orWhere('type', 'like', '%' . $this->search . '%');
                    });
                })
                ->orderBy('sort_order')
                ->latest()
                ->paginate(10);
        } else {
            $items = OrganizationHighlightSectionItem::where('section_id', $this->selected_section_id)
                ->when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('title->ar', 'like', '%' . $this->search . '%')
                          ->orWhere('title->en', 'like', '%' . $this->search . '%')
                          ->orWhere('value', 'like', '%' . $this->search . '%');
                    });
                })
                ->orderBy('order')
                ->latest()
                ->paginate(10);
        }
        
        return view('livewire.admin.highlight-sections', [
            'organizations' => $organizations,
            'sections' => $sections,
            'items' => $items,
        ])->layout('components.layouts.admin');
    }
}