<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Stock;

class ApisProducts extends Component
{
    public $api_url = '';
    public $api_method = 'GET';
    public $api_headers = '';
    public $api_body = '';
    public $warehouse_id = 0;
    public $lang = 'ar';
    public $response_data = [];
    public $products = [];
    public $step = 1;
    public $data_path = '';
    
    // Field mapping - updated with new fields
    public $fieldMapping = [
        'name' => '',
        'description' => '',
        'scientific_name' => '',
        'pharmacology' => '',
        'manufacturing_companies' => '',
        'price' => '',
        'discount' => '',
        'quantity' => '',
        'sku' => '',
        'unique_number' => '',
        'unit' => '',
    ];

    public $targetFields = [
        'name' => 'الاسم',
        'description' => 'الوصف',
        'scientific_name' => 'الاسم العلمي',
        'pharmacology' => 'الفارماكولوجي',
        'manufacturing_companies' => 'الشركات المنتجة',
        'price' => 'السعر',
        'discount' => 'الخصم',
        'quantity' => 'الكمية',
        'sku' => 'رمز المنتج',
        'unique_number' => 'الرقم الفريد',
        'unit' => 'الوحدة',
    ];

    // Fetch data from API
    public function fetchData()
    {
        $this->validate([
            'api_url' => 'required|url',
            'api_method' => 'required|in:GET,POST',
        ]);

        try {
            // Parse headers
            $headers = [];
            if (!empty($this->api_headers)) {
                $headerLines = explode("\n", $this->api_headers);
                foreach ($headerLines as $line) {
                    $parts = explode(':', $line, 2);
                    if (count($parts) === 2) {
                        $headers[trim($parts[0])] = trim($parts[1]);
                    }
                }
            }

            // Make API request
            $request = Http::withHeaders($headers);
            
            if ($this->api_method === 'GET') {
                $response = $request->get($this->api_url);
            } else {
                $body = !empty($this->api_body) ? json_decode($this->api_body, true) : [];
                $response = $request->post($this->api_url, $body);
            }

            if ($response->successful()) {
                $this->response_data = $response->json();
                
                // Extract products from response
                $this->extractProducts();
                
                if (empty($this->products)) {
                    session()->flash('error', 'لم يتم العثور على منتجات في البيانات المُرجعة');
                    return;
                }

                // Auto-detect field mapping
                $this->autoDetectMapping();
                
                $this->step = 2;
                session()->flash('success', 'تم جلب البيانات بنجاح! تم العثور على ' . count($this->products) . ' منتج');
            } else {
                session()->flash('error', 'فشل الاتصال بالـ API: ' . $response->status());
            }

        } catch (\Exception $e) {
            session()->flash('error', 'خطأ: ' . $e->getMessage());
        }
    }

    // Extract products from response based on data_path
    private function extractProducts()
    {
        $data = $this->response_data;
        
        if (empty($this->data_path)) {
            // Try common paths
            $commonPaths = ['data', 'products', 'items', 'results', 'data.products', 'data.items'];
            
            foreach ($commonPaths as $path) {
                $extracted = $this->getNestedValue($data, $path);
                if (is_array($extracted) && !empty($extracted) && $this->isProductArray($extracted)) {
                    $this->products = $extracted;
                    $this->data_path = $path;
                    return;
                }
            }
            
            // If root is array of products
            if ($this->isProductArray($data)) {
                $this->products = $data;
                return;
            }
        } else {
            // Use specified path
            $extracted = $this->getNestedValue($data, $this->data_path);
            if (is_array($extracted)) {
                $this->products = $extracted;
            }
        }
    }

    // Get nested value from array using dot notation
    private function getNestedValue($array, $path)
    {
        $keys = explode('.', $path);
        $value = $array;
        
        foreach ($keys as $key) {
            if (isset($value[$key])) {
                $value = $value[$key];
            } else {
                return null;
            }
        }
        
        return $value;
    }

    // Check if array is likely a product array
    private function isProductArray($data)
    {
        if (!is_array($data) || empty($data)) {
            return false;
        }
        
        $firstItem = is_array($data) ? reset($data) : null;
        if (!is_array($firstItem)) {
            return false;
        }
        
        // Check for common product fields
        $productFields = ['name', 'title', 'price', 'product_name', 'sku', 'scientific_name'];
        foreach ($productFields as $field) {
            if (isset($firstItem[$field])) {
                return true;
            }
        }
        
        return false;
    }

    // Auto-detect field mapping - enhanced with new fields
    private function autoDetectMapping()
    {
        if (empty($this->products)) {
            return;
        }

        $firstProduct = reset($this->products);
        $availableFields = array_keys($firstProduct);

        // Arabic field mappings for better detection
        $arabicMappings = [
            'scientific_name' => ['اسم علمي', 'الاسم العلمي', 'علمي', 'scientific', 'scientificname'],
            'pharmacology' => ['فارماكولوجي', 'الفارماكولوجي', 'صيدلة', 'pharmacology', 'pharmaceutical'],
            'manufacturing_companies' => ['شركات منتجة', 'الشركات المنتجة', 'منتج', 'صانع', 'manufacturer', 'company', 'companies'],
            'unit' => ['وحدة', 'الوحدة', 'unit'],
        ];

        foreach ($this->targetFields as $targetField => $label) {
            foreach ($availableFields as $apiField) {
                $apiFieldLower = strtolower($apiField);
                $targetFieldLower = strtolower($targetField);
                
                // Direct match or contains
                if ($apiFieldLower === $targetFieldLower || 
                    str_contains($apiFieldLower, $targetFieldLower) ||
                    str_contains($targetFieldLower, $apiFieldLower)) {
                    $this->fieldMapping[$targetField] = $apiField;
                    break;
                }
                
                // Check Arabic mappings
                if (isset($arabicMappings[$targetField])) {
                    foreach ($arabicMappings[$targetField] as $arabicTerm) {
                        if (str_contains($apiFieldLower, strtolower($arabicTerm))) {
                            $this->fieldMapping[$targetField] = $apiField;
                            break 2;
                        }
                    }
                }
                
                // Special cases
                if ($targetField === 'name' && in_array($apiFieldLower, ['title', 'product_name', 'productname'])) {
                    $this->fieldMapping[$targetField] = $apiField;
                    break;
                }
            }
        }
    }

    // Get available API fields from first product
    public function getAvailableFields()
    {
        if (empty($this->products)) {
            return [];
        }
        return array_keys(reset($this->products));
    }

    // Preview mapped data
    public function preview()
    {
        if ($this->lang == 0) {
            session()->flash('error', 'يرجى اختيار اللغة الأساسية');
            return;
        }

        if (empty($this->fieldMapping['name'])) {
            session()->flash('error', 'يجب ربط حقل الاسم على الأقل');
            return;
        }

        $this->step = 3;
    }

    // Import products
    public function import()
    {
        try {
            DB::beginTransaction();

            $organizationId = auth()->user()->organizations()->first()->id;
            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($this->products as $index => $productData) {
                try {
                    $mappedData = $this->mapProductData($productData);
                    
                    if (empty($mappedData['name'])) {
                        continue;
                    }

                    $productRecord = $this->prepareProductData($mappedData, $organizationId);
                    $product = Product::create($productRecord);

                    $successCount++;

                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "المنتج " . ($index + 1) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            $message = "تم استيراد {$successCount} منتج بنجاح!";
            if ($errorCount > 0) {
                $message .= " فشل استيراد {$errorCount} منتج.";
                if (count($errors) <= 5) {
                    $message .= " الأخطاء: " . implode(', ', $errors);
                }
            }

            session()->flash('success', $message);
            $this->reset();

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'خطأ في استيراد البيانات: ' . $e->getMessage());
        }
    }

    // Map API product data to our format
    private function mapProductData($productData)
    {
        $mapped = [];
        
        foreach ($this->fieldMapping as $targetField => $apiField) {
            if (!empty($apiField) && isset($productData[$apiField])) {
                $mapped[$targetField] = $productData[$apiField];
            }
        }
        
        return $mapped;
    }

    // Prepare product data for insertion - updated with new fields
    private function prepareProductData($mappedData, $organizationId)
    {
        $primaryLang = $this->lang;
        $secondaryLang = $primaryLang === 'ar' ? 'en' : 'ar';

        $name = [
            $primaryLang => $mappedData['name'] ?? '',
            $secondaryLang => $mappedData['name'] ?? '',
        ];

        $description = [
            $primaryLang => $mappedData['description'] ?? '',
            $secondaryLang => $mappedData['description'] ?? '',
        ];

        return [
            'organization_id' => $organizationId,
            'name' => $name,
            'description' => $description,
            'scientific_name' => $mappedData['scientific_name'] ?? null,
            'pharmacology' => $mappedData['pharmacology'] ?? null,
            'manufacturing_companies' => $mappedData['manufacturing_companies'] ?? null,
            'price' => $mappedData['price'] ?? 0,
            'discount' => $mappedData['discount'] ?? 0,
            'sku' => $mappedData['sku'] ?? $this->generateSKU(),
            'unique_number' => $mappedData['unique_number'] ?? null,
            'unit' => $mappedData['unit'] ?? 'piece',
            'status' => 'active',
            'category_id' => null,
            'brand_id' => null,
            'branch_id' => null,
            'attributes' => null,
        ];
    }

    private function generateSKU()
    {
        return 'PRD-' . strtoupper(uniqid());
    }

    public function back()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function render()
    {
        return view('livewire.admin.apis-products')
            ->layout('components.layouts.admin');
    }
}