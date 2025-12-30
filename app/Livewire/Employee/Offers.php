<?php

namespace App\Livewire\Employee;

use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductChildern;
use App\Models\OrganizationBranche;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Offers extends Component
{
    use WithPagination, WithFileUploads;

    // Offer properties
    public $offer_id;
    public $title_ar, $title_en;
    public $description_ar, $description_en;
    public $discount_percentage;
    public $discount_amount;
    public $min_order_amount;
    public $total_price;
    public $start_date;
    public $end_date;
    public $status = 'draft';
    public $branch_id;
    public $image;
    public $existing_image;
    public $meta;
    
    // Products for offer - tracking product children with quantities and discounts
    public $selected_product_children = []; // [product_childern_id => true/false]
    public $product_data = []; // [product_childern_id => ['qty' => X, 'percentage' => Y, 'amount' => Z, 'custom_price' => W]]
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';
    public $filter_status = '';
    public $filter_branch = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'total_price' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive,expired,draft',
            'branch_id' => 'nullable|exists:organization_branches,id',
            'image' => 'nullable|image|max:2048',
            'meta' => 'nullable|string',
        ];
    }
    
    protected function validateProductChildren()
    {
        $selectedIds = array_keys(array_filter($this->selected_product_children));
        
        if (empty($selectedIds)) {
            $this->addError('selected_product_children', translate_inc('select_at_least_one_product'));
            return false;
        }
        
        $validIds = ProductChildern::whereIn('id', $selectedIds)
            ->where('organization_id', get_user_organization()->organization_id)
            ->where('status', 'active')
            ->pluck('id')
            ->toArray();
        
        $invalidIds = array_diff($selectedIds, $validIds);
        
        if (!empty($invalidIds)) {
            $this->addError('selected_product_children', translate_inc('some_products_invalid'));
            return false;
        }
        
        return true;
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
        $this->offer_id = null;
        $this->title_ar = '';
        $this->title_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->discount_percentage = null;
        $this->discount_amount = null;
        $this->min_order_amount = null;
        $this->total_price = null;
        $this->start_date = null;
        $this->end_date = null;
        $this->status = 'draft';
        $this->branch_id = null;
        $this->image = null;
        $this->existing_image = null;
        $this->meta = '';
        $this->selected_product_children = [];
        $this->product_data = [];
    }

    public function toggleProductChild($productChildId)
    {
        if (isset($this->selected_product_children[$productChildId]) && $this->selected_product_children[$productChildId]) {
            $this->selected_product_children[$productChildId] = false;
            unset($this->product_data[$productChildId]);
        } else {
            $this->selected_product_children[$productChildId] = true;
            $this->product_data[$productChildId] = [
                'qty' => 1,
                'percentage' => null,
                'amount' => null,
                'custom_price' => null,
            ];
        }
    }

    public function store()
    {
        $this->validate();
        
        if (!$this->validateProductChildren()) {
            return;
        }

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;

                $data = [
                    'organization_id' => $organizationId,
                    'branch_id' => $this->branch_id,
                    'title' => ['ar' => $this->title_ar, 'en' => $this->title_en],
                    'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
                    'discount_percentage' => $this->discount_percentage,
                    'discount_amount' => $this->discount_amount,
                    'min_order_amount' => $this->min_order_amount,
                    'total_price' => $this->total_price,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'status' => $this->status,
                    'meta' => $this->meta ? json_decode($this->meta, true) : null,
                ];

                if ($this->image) {
                    $data['image'] = $this->image->store('offers', 'public');
                }

                $offer = Offer::create($data);

                // Attach product children with custom data
                foreach (array_keys(array_filter($this->selected_product_children)) as $productChildId) {
                    $productChild = ProductChildern::findOrFail($productChildId);
                    $productData = $this->product_data[$productChildId] ?? [];
                    
                    $offer->products()->attach($productChild->product_id, [
                        'product_childern_id' => $productChildId,
                        'custom_qty' => $productData['qty'] ?? 1,
                        'custom_discount_percentage' => $productData['percentage'] ?? null,
                        'custom_discount_amount' => $productData['amount'] ?? null,
                        'custom_price' => $productData['custom_price'] ?? null,
                    ]);
                }
            });

            session()->flash('message', translate_inc('offer_created_successfully'));
            $this->closeModal();
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_creating_offer') . ': ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $offer = Offer::with(['productChildren.product'])->findOrFail($id);
            
            $titles = is_array($offer->title) ? $offer->title : json_decode($offer->title, true);
            $descriptions = is_array($offer->description) ? $offer->description : json_decode($offer->description, true);
            
            $this->offer_id = $offer->id;
            $this->title_ar = $titles['ar'] ?? '';
            $this->title_en = $titles['en'] ?? '';
            $this->description_ar = $descriptions['ar'] ?? '';
            $this->description_en = $descriptions['en'] ?? '';
            $this->discount_percentage = $offer->discount_percentage;
            $this->discount_amount = $offer->discount_amount;
            $this->min_order_amount = $offer->min_order_amount;
            $this->total_price = $offer->total_price;
            $this->start_date = $offer->start_date;
            $this->end_date = $offer->end_date;
            $this->status = $offer->status;
            $this->branch_id = $offer->branch_id;
            $this->existing_image = $offer->image;
            $this->meta = $offer->meta ? json_encode($offer->meta) : '';
            
            // Load product children and their data
            $this->selected_product_children = [];
            $this->product_data = [];
            
            foreach ($offer->productChildren as $productChild) {
                $this->selected_product_children[$productChild->id] = true;
                $this->product_data[$productChild->id] = [
                    'qty' => $productChild->pivot->custom_qty ?? 1,
                    'percentage' => $productChild->pivot->custom_discount_percentage,
                    'amount' => $productChild->pivot->custom_discount_amount,
                    'custom_price' => $productChild->pivot->custom_price,
                ];
            }
            
            $this->showModal = true;
            $this->isEdit = true;
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_loading_offer') . ': ' . $e->getMessage());
        }
    }

    public function update()
    {
        $this->validate();
        
        if (!$this->validateProductChildren()) {
            return;
        }

        try {
            DB::transaction(function () {
                $offer = Offer::findOrFail($this->offer_id);
                
                $data = [
                    'branch_id' => $this->branch_id,
                    'title' => ['ar' => $this->title_ar, 'en' => $this->title_en],
                    'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
                    'discount_percentage' => $this->discount_percentage,
                    'discount_amount' => $this->discount_amount,
                    'min_order_amount' => $this->min_order_amount,
                    'total_price' => $this->total_price,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'status' => $this->status,
                    'meta' => $this->meta ? json_decode($this->meta, true) : null,
                ];

                if ($this->image) {
                    if ($offer->image) {
                        Storage::disk('public')->delete($offer->image);
                    }
                    $data['image'] = $this->image->store('offers', 'public');
                }

                $offer->update($data);

                // Sync product children with custom data
                $offer->products()->detach();
                
                foreach (array_keys(array_filter($this->selected_product_children)) as $productChildId) {
                    $productChild = ProductChildern::findOrFail($productChildId);
                    $productData = $this->product_data[$productChildId] ?? [];
                    
                    $offer->products()->attach($productChild->product_id, [
                        'product_childern_id' => $productChildId,
                        'custom_qty' => $productData['qty'] ?? 1,
                        'custom_discount_percentage' => $productData['percentage'] ?? null,
                        'custom_discount_amount' => $productData['amount'] ?? null,
                        'custom_price' => $productData['custom_price'] ?? null,
                    ]);
                }
            });

            session()->flash('message', translate_inc('offer_updated_successfully'));
            $this->closeModal();
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_offer') . ': ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            
            $offer->delete();
            session()->flash('message', translate_inc('offer_deleted_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_offer') . ': ' . $e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            $offer->update(['status' => 'active']);
            session()->flash('message', translate_inc('offer_activated_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_activating_offer') . ': ' . $e->getMessage());
        }
    }

    public function deactivate($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            $offer->update(['status' => 'inactive']);
            session()->flash('message', translate_inc('offer_deactivated_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deactivating_offer') . ': ' . $e->getMessage());
        }
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $offers = Offer::where('organization_id', $organizationId)
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter_status, function($query) {
                $query->where('status', $this->filter_status);
            })
            ->when($this->filter_branch, function($query) {
                $query->where('branch_id', $this->filter_branch);
            })
            ->with(['branch', 'productChildren.product'])
            ->latest()
            ->paginate(10);

        // Get active product children grouped by parent product
        $productChildren = ProductChildern::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->with(['product'])
            ->get()
            ->filter(function($child) {
                return $child->product !== null;
            })
            ->groupBy('product_id');
            
        $branches = OrganizationBranche::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->get();
        
        return view('livewire.employee.offers', [
            'offers' => $offers,
            'productChildren' => $productChildren,
            'branches' => $branches,
        ])->layout('components.layouts.employee');
    }
}