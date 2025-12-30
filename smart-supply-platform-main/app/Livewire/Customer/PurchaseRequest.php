<?php

namespace App\Livewire\Customer;

use Livewire\Component;

class PurchaseRequest extends Component
{
    public $stap = 1;
    public $option = '';
    public $selectedSupplier = null;
    public $selectedProducts = [];
    public $searchTerm = '';
    public $categoryFilter = 'all';
    
    // Select option and move to step 2
    public function selectOption($option)
    {
        $this->option = $option;
        $this->stap = 2;
    }
    
    // Go back to previous step
    public function goBack()
    {
        if ($this->stap > 1) {
            $this->stap--;
            
            // Reset selections when going back to step 1
            if ($this->stap === 1) {
                $this->reset(['option', 'selectedSupplier', 'selectedProducts']);
            }
        }
    }
    
    // Select a supplier (for supplier-first flow)
    // public function selectSupplier($supplierId)
    // {
    //     $this->selectedSupplier = $supplierId;
    //     $this->stap = 3; // Move to products selection for this supplier
    // }
    
    // Add product to cart
    // public function addProduct($productId)
    // {
    //     if (!in_array($productId, $this->selectedProducts)) {
    //         $this->selectedProducts[] = $productId;
            
    //         // Optional: Show success message
    //         session()->flash('message', 'Product added to request!');
    //     }
    // }
    
    // Remove product from cart
    // public function removeProduct($productId)
    // {
    //     $this->selectedProducts = array_filter(
    //         $this->selectedProducts, 
    //         fn($id) => $id !== $productId
    //     );
    // }
    
    // Update quantity for a product
    // public function updateQuantity($productId, $quantity)
    // {
    //     // Store quantities in session or property
    //     $this->quantities[$productId] = max(1, (int)$quantity);
    // }
    
    // Continue to next step
    // public function continue()
    // {
    //     if ($this->option === 'supplier' && $this->stap === 2) {
    //         // Need to select a supplier first
    //         session()->flash('error', 'Please select a supplier first');
    //         return;
    //     }
        
    //     if (empty($this->selectedProducts)) {
    //         session()->flash('error', 'Please add at least one product');
    //         return;
    //     }
        
    //     $this->stap++;
    // }
    
    // Submit the purchase request
    // public function submitRequest()
    // {
    //     $this->validate([
    //         'selectedProducts' => 'required|array|min:1',
    //         'option' => 'required|in:supplier,products',
    //     ]);
        
    //     // Process the purchase request
    //     // PurchaseRequest::create([...]);
        
    //     session()->flash('success', 'Purchase request submitted successfully!');
        
    //     // Redirect or reset
    //     return redirect()->route('customer.dashboard');
    // }
    
    // Reset the form
    // public function resetForm()
    // {
    //     $this->reset();
    // }

    public function render()
    {
        // Fetch data based on current step and option
        $data = [];
        
        if ($this->stap === 2 && $this->option === 'supplier') {
            // $data['suppliers'] = Supplier::where('status', 'active')
            //     ->when($this->searchTerm, function($query) {
            //         $query->where('name', 'like', '%' . $this->searchTerm . '%');
            //     })
            //     ->get();
        }
        
        if (($this->stap === 2 && $this->option === 'products') || $this->stap === 3) {
            // $data['products'] = Product::with('supplier')
            //     ->when($this->selectedSupplier, function($query) {
            //         $query->where('supplier_id', $this->selectedSupplier);
            //     })
            //     ->when($this->searchTerm, function($query) {
            //         $query->where('name', 'like', '%' . $this->searchTerm . '%');
            //     })
            //     ->when($this->categoryFilter !== 'all', function($query) {
            //         $query->where('category', $this->categoryFilter);
            //     })
            //     ->get();
        }
        
        return view('livewire.customer.purchase-request', $data)
            ->layout('components.layouts.customer');
    }
}