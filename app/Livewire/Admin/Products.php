<?php

namespace App\Livewire\Admin;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\{OrganizationBranche,Organization};
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Products extends Component
{
     use WithPagination, WithFileUploads;

    public $product_id;
    public $name_ar, $name_en;
    public $description_ar, $description_en;
    public $price = 0;
    public $sku;
    public $unit;
    public $image;
    public $existing_image;
    public $status = 'active';
    public $category_id;
    public $brand_id;
    public $branch_id;
    public $product_attributes;

    public $manufacturing_companies;
    public $pharmacology;
    public $scientific_name;


    public $showModal = false;
    public $showImportModal = false;
    public $isEdit = false;
    public $search = '';
    public $csvFile;
    public $importResults = [];

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sku' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
            'product_attributes' => 'nullable|string',
        ];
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

    public function openImportModal()
    {
        $this->showImportModal = true;
        $this->csvFile = null;
        $this->importResults = [];
    }

    public function closeImportModal()
    {
        $this->showImportModal = false;
        $this->csvFile = null;
        $this->importResults = [];
    }

    public function resetFields()
    {
        $this->product_id = null;

        $this->manufacturing_companies = '';
        $this->pharmacology = '';
        $this->scientific_name = '';
        
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->price = 0;
        $this->sku = '';
        $this->unit = '';
        $this->image = null;
        $this->existing_image = null;
        $this->status = 'active';
        $this->category_id = null;
        $this->brand_id = null;
        $this->branch_id = null;
        $this->product_attributes = '';
    }

    public function exportCSV()
    {
        // $organizationId = get_user_organization()->organization_id;
        // Organization
        // where('organization_id', $organizationId)
            // ->
        $products = Product::with(['category', 'brand', 'branch'])
            ->get();

        $csvFileName = 'products_export_' . date('Y-m-d_His') . '.csv';

        // Create CSV content in memory
        $handle = fopen('php://temp', 'r+');
        
        // Add BOM for UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        $headers = [
            'ID',
            'Name (AR)',
            'Name (EN)',
            'Description (AR)',
            'Description (EN)',
            'manufacturing_companies',
            'pharmacology',
            'scientific_name',
            'Price',
            'SKU',
            'Unit',
            'Status',
            'Category',
            'Brand',
            'Branch',
            'Attributes',
            'Image'
        ];
        
        fputcsv($handle, $headers);

        foreach ($products as $product) {
            $name = is_string($product->name) ? json_decode($product->name, true) : $product->name;
            $description = is_string($product->description) ? json_decode($product->description, true) : $product->description;
            
            fputcsv($handle, [
                $product->id,
                $name['ar'] ?? '',
                $name['en'] ?? '',
                $description['ar'] ?? '',
                $description['en'] ?? '',
                $product->manufacturing_companies,
                $product->pharmacology,
                $product->scientific_name,
                $product->price,
                $product->sku,
                $product->unit,
                $product->status,
                $product->category ? localize($product->category->name) : '',
                $product->brand ? localize($product->brand->name) : '',
                $product->branch ? localize($product->branch->name) : '',
                $product->attributes ? json_encode($product->attributes) : '',
                $product->image
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response()->streamDownload(function() use ($csv) {
            echo $csv;
        }, $csvFileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ]);
    }

    public function importCSV()
    {
        $this->validate([
            'csvFile' => 'required|file|mimes:csv,txt|max:10240',
        ]);

          $organizationId =  Organization::where('main',1)->first()->id;
        // $organizationId = get_user_organization()->organization_id;
        $path = $this->csvFile->getRealPath();
        $file = fopen($path, 'r');
        
        // Skip BOM if present
        $bom = fread($file, 3);
        if ($bom != chr(0xEF).chr(0xBB).chr(0xBF)) {
            rewind($file);
        }
        
        $header = fgetcsv($file);
        
        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::beginTransaction();
        
        try {
            $rowNumber = 1;
            while (($row = fgetcsv($file)) !== false) {
                $rowNumber++;
                
                try {
                    // Map CSV columns
                    $data = array_combine($header, $row);
                    
                    // Find category by name if provided
                    $categoryId = null;
                    if (!empty($data['Category'])) {
                        $category = Category::where('status', 'active')
                            ->where(function($q) use ($data) {
                                $q->where('name->ar', $data['Category'])
                                  ->orWhere('name->en', $data['Category']);
                            })->first();
                        $categoryId = $category ? $category->id : null;
                    }
                    
                    // Find brand by name if provided
                    $brandId = null;
                    if (!empty($data['Brand'])) {
                        $brand = Brand::where('status', 'active')
                            ->where(function($q) use ($data) {
                                $q->where('name->ar', $data['Brand'])
                                  ->orWhere('name->en', $data['Brand']);
                            })->first();
                        $brandId = $brand ? $brand->id : null;
                    }
                    
                    // Find branch by name if provided
                    $branchId = null;
                    if (!empty($data['Branch'])) {
                        $branch = OrganizationBranche::where('organization_id', $organizationId)
                            ->where(function($q) use ($data) {
                                $q->where('name->ar', $data['Branch'])
                                  ->orWhere('name->en', $data['Branch']);
                            })->first();
                        $branchId = $branch ? $branch->id : null;
                    }
                    
                    // Parse attributes
                    $attributes = null;
                    if (!empty($data['Attributes'])) {
                        $attributes = json_decode($data['Attributes'], true);
                    }
                    
                    // Create or update product
                    $productData = [
                        'organization_id' => $organizationId,
                        'name' => [
                            'ar' => $data['Name (AR)'] ?? '',
                            'en' => $data['Name (EN)'] ?? ''
                        ],
                        'description' => [
                            'ar' => $data['Description (AR)'] ?? '',
                            'en' => $data['Description (EN)'] ?? ''
                        ],
                        'manufacturing_companies' => $data['manufacturing_companies'] ?? '',
                        'pharmacology' => $data['pharmacology'] ?? '',
                        'scientific_name' => $data['scientific_name'] ?? '',
                        'price' => $data['Price'] ?? 0,
                        'sku' => $data['SKU'] ?? null,
                        'unit' => $data['Unit'] ?? null,
                        'status' => $data['Status'] ?? 'active',
                        'category_id' => $categoryId,
                        'brand_id' => $brandId,
                        'branch_id' => $branchId,
                        'attributes' => $attributes,
                    ];
                    
                    // Check if product exists by SKU or ID
                    $existingProduct = null;
                    if (!empty($data['ID'])) {
                        $existingProduct = Product::where('organization_id', $organizationId)
                            ->where('id', $data['ID'])->first();
                    } elseif (!empty($data['SKU'])) {
                        $existingProduct = Product::where('organization_id', $organizationId)
                            ->where('sku', $data['SKU'])->first();
                    }
                    
                    if ($existingProduct) {
                        $existingProduct->update($productData);
                    } else {
                        Product::create($productData);
                    }
                    
                    $successCount++;
                    
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                }
            }
            
            DB::commit();
            fclose($file);
            
            $this->importResults = [
                'success' => $successCount,
                'errors' => $errorCount,
                'error_messages' => $errors
            ];
            
            if ($successCount > 0) {
                session()->flash('message', "تم استيراد {$successCount} منتج بنجاح");
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            fclose($file);
            session()->flash('error', 'حدث خطأ أثناء الاستيراد: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'ID',
            'Name (AR)',
            'Name (EN)',
            'Description (AR)',
            'Description (EN)',
            'manufacturing_companies',
            'pharmacology',
            'scientific_name',
            'Price',
            'SKU',
            'Unit',
            'Status',
            'Category',
            'Brand',
            'Branch',
            'Attributes',
            'Image'
        ];

        $sampleData = [
            '',
            'منتج تجريبي',
            'Sample Product',
            'وصف المنتج',
            'Product Description',
            '100.00',
            'SKU001',
            '',
            '',
            '',
            'piece',
            'active',
            'Electronics',
            'Samsung',
            'Main Branch',
            '{"color":"red","size":"large"}',
            ''
        ];

        $csvFileName = 'products_template.csv';
        $handle = fopen('php://temp', 'r+');
        
        // Add BOM for UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, $headers);
        fputcsv($handle, $sampleData);
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response()->streamDownload(function() use ($csv) {
            echo $csv;
        }, $csvFileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ]);
    }

    public function store()
    {
        $this->validate();

        $organizationId = auth()->user()->organizations()->first()->id;

        $data = [
            'organization_id' => $organizationId,
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'price' => $this->price,
            'sku' => $this->sku,
            'unit' => $this->unit,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'branch_id' => $this->branch_id,
            'attributes' => $this->product_attributes ? json_decode($this->product_attributes, true) : null,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        Product::create($data);

        session()->flash('message', 'تم إضافة المنتج بنجاح');
        $this->closeModal();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        $names = is_array($product->name) ? $product->name : json_decode($product->name, true);
        $descriptions = is_array($product->description) ? $product->description : json_decode($product->description, true);
        
        $this->product_id = $product->id;
        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';
        $this->description_ar = $descriptions['ar'] ?? '';
        $this->description_en = $descriptions['en'] ?? '';
        $this->price = $product->price;
        $this->sku = $product->sku;
        $this->scientific_name = $product->scientific_name;
        $this->pharmacology = $product->pharmacology;
        $this->manufacturing_companies = $product->manufacturing_companies;
        


        $this->unit = $product->unit;
        $this->existing_image = $product->image;
        $this->status = $product->status;
        $this->category_id = $product->category_id;
        $this->brand_id = $product->brand_id;
        $this->branch_id = $product->branch_id;
        $this->product_attributes = $product->attributes ? json_encode($product->attributes) : '';
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $product = Product::findOrFail($this->product_id);
        
        $data = [
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            


            'manufacturing_companies' => $this->manufacturing_companies,
            'pharmacology' => $this->pharmacology,
            'scientific_name' => $this->scientific_name,
            'price' => $this->price,
            'sku' => $this->sku,
            'unit' => $this->unit,
            'status' => $this->status,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'branch_id' => $this->branch_id,
            'attributes' => $this->product_attributes ? json_decode($this->product_attributes, true) : null,
        ];

        if ($this->image) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->image->store('products', 'public');
        }

        $product->update($data);

        session()->flash('message', 'تم تحديث المنتج بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        session()->flash('message', 'تم حذف المنتج بنجاح');
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        // where('organization_id', $organizationId)
        //     ->
        $products = Product::when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('manufacturing_companies', 'like', '%' . $this->search . '%')
                        ->orWhere('pharmacology', 'like', '%' . $this->search . '%')
                          ->orWhere('scientific_name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->with(['category', 'brand', 'branch'])
            ->latest()
            ->paginate(10);

        $categories = Category::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();
        $branches = OrganizationBranche::where('organization_id', $organizationId)->get();
    
        return view('livewire.admin.products', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'branches' => $branches,
        ])->layout('components.layouts.admin');
    }
}
