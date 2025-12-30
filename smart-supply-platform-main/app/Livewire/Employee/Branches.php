<?php

namespace App\Livewire\Employee;

use App\Models\OrganizationBranche;
use App\Models\City;
use App\Models\User;
use App\Models\InstitutionalWork;
use App\Models\BranchInstitutionalWork;
use Livewire\Component;
use Livewire\WithPagination;
 use Illuminate\Validation\Rule;

class Branches extends Component
{
    use WithPagination;

    public $branch_id;
    public $name_ar, $name_en,$branche_number;
    public $description_ar, $description_en;
    public $address, $city_name, $state, $country, $postal_code;
    public $latitude, $longitude;
    public $phone, $email;
    public $google_map;
    public $contact_info;
    public $manager_id;
    public $city_id;
    public $status = 'active';
    public $selectedInstitutionalWorks = [];
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'address' => 'nullable|string',
            'city_name' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'manager_id' => 'nullable|exists:users,id',
            'city_id' => 'nullable|exists:cities,id',
            'status' => 'required|in:active,inactive',
            'selectedInstitutionalWorks' => 'nullable|array',
            'selectedInstitutionalWorks.*' => 'exists:institutional_works,id',
            // 'branche_number' => [
            // 'nullable',
            // 'string',
            // 'max:255',
            // Rule::unique('organization_branches', 'branche_number')
            // ->ignore($this->branch_id),
            // ],

            // 'branche_number' => 'nullable|string|max:255|unique:organization_branches,branche_number,' 
            // . $this->branch_id . ',id',

        //    'branche_number' => 'nullable|string|max:255|unique:organization_branches,branche_number,' . $this->branch_id,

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

    public function resetFields()
    {
        $this->branch_id = null;
        $this->branche_number = 0;
        // branche_number
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->address = '';
        $this->city_name = '';
        $this->state = '';
        $this->postal_code = '';
        $this->latitude = null;
        $this->longitude = null;
        $this->phone = '';
        $this->email = '';
        $this->contact_info = '';
        $this->manager_id = null;
        $this->city_id = null;
        $this->status = 'active';
        $this->selectedInstitutionalWorks = [];
    }

    public function store()
    {
        $this->validate();
   
        $organizationId = auth()->user()->organizations()->first()->id;
          
        $branch = OrganizationBranche::create([
            'organization_id' => $organizationId,
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'address' => $this->address,
            'city' => $this->city_name,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'email' => $this->email,
            'contact_info' => $this->contact_info,
            'manager_id' => $this->manager_id,
            'city_id' => $this->city_id,
            'branche_number' => $this->branche_number,
            'status' => $this->status,
        ]);

        // Attach institutional works
        if (!empty($this->selectedInstitutionalWorks)) {
            foreach ($this->selectedInstitutionalWorks as $workId) {
                BranchInstitutionalWork::create([
                    'organization_branch_id' => $branch->id,
                    'institutional_work_id' => $workId,
                ]);
            }
        }

        session()->flash('message', 'تم إضافة الفرع بنجاح');
        $this->closeModal();
    }
public function updatedGoogleMap()
{
    if ($this->google_map) {
        $this->extractCoordinates($this->google_map);
    }
}

private function extractCoordinates($url)
{
    // Reset coordinates
    $this->latitude = null;
    $this->longitude = null;
    
    // Decode URL first
    $url = urldecode($url);
    
    // Pattern 1: 3d parameter (most reliable for decimal format)
    // Example: 3d24.448558!4d32.589694
    if (preg_match('/!3d(-?\d+\.?\d*)!4d(-?\d+\.?\d*)/', $url, $matches)) {
        $this->latitude = $matches[1];
        $this->longitude = $matches[2];
        return;
    }
    
    // Pattern 2: @lat,lng format (e.g., @24.448558,32.589694)
    if (preg_match('/@(-?\d+\.?\d*),(-?\d+\.?\d*)/', $url, $matches)) {
        $this->latitude = $matches[1];
        $this->longitude = $matches[2];
        return;
    }
    
    // Pattern 3: DMS format in the path
    // Example: 24°26'54.8"N+32°35'22.9"E
    if (preg_match('/(\d+)°(\d+)\'([\d.]+)"([NS])[\+\s]+(\d+)°(\d+)\'([\d.]+)"([EW])/', $url, $matches)) {
        $lat = $matches[1] + ($matches[2] / 60) + ($matches[3] / 3600);
        $lng = $matches[5] + ($matches[6] / 60) + ($matches[7] / 3600);
        
        // Apply direction
        if ($matches[4] === 'S') $lat = -$lat;
        if ($matches[8] === 'W') $lng = -$lng;
        
        $this->latitude = round($lat, 6);
        $this->longitude = round($lng, 6);
        return;
    }
    
    // Pattern 4: q=lat,lng format
    if (preg_match('/q=(-?\d+\.?\d*),(-?\d+\.?\d*)/', $url, $matches)) {
        $this->latitude = $matches[1];
        $this->longitude = $matches[2];
        return;
    }
    
    // Pattern 5: ll=lat,lng format
    if (preg_match('/ll=(-?\d+\.?\d*),(-?\d+\.?\d*)/', $url, $matches)) {
        $this->latitude = $matches[1];
        $this->longitude = $matches[2];
        return;
    }
    
    // Pattern 6: place coordinates
    if (preg_match('/place\/[^@]*@(-?\d+\.?\d*),(-?\d+\.?\d*)/', $url, $matches)) {
        $this->latitude = $matches[1];
        $this->longitude = $matches[2];
        return;
    }
}
    public function edit($id)
    {
        $branch = OrganizationBranche::findOrFail($id);
        $names = json_decode($branch->name, true);
        $descriptions = is_array($branch->description)
            ? $branch->description
            : json_decode($branch->description, true);
        
        $this->branch_id = $branch->id;
        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';
        $this->description_ar = $descriptions['ar'] ?? '';
        $this->description_en = $descriptions['en'] ?? '';
        $this->address = $branch->address;
        $this->city_name = $branch->city;
        $this->state = $branch->state;
        $this->country = $branch->country;
        $this->postal_code = $branch->postal_code;
        $this->branche_number = $branch->branche_number;
        $this->latitude = $branch->latitude;
        
        $this->longitude = $branch->longitude;
        $this->phone = $branch->phone;
        $this->email = $branch->email;
        $this->manager_id = $branch->manager_id;
        $this->city_id = $branch->city_id;
        $this->status = $branch->status;
        
        // Load existing institutional works
        $this->selectedInstitutionalWorks = $branch->institutionalWorks()
            ->pluck('institutional_work_id')
            ->toArray();
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
                // dd('sdfw');

        $this->validate();

        $branch = OrganizationBranche::findOrFail($this->branch_id);
        
        $branch->update([
            'name' => ['ar' => $this->name_ar, 'en' => $this->name_en],
            'description' => ['ar' => $this->description_ar, 'en' => $this->description_en],
            'branche_number' => $this->branche_number,
            'address' => $this->address,
            'city' => $this->city_name,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'email' => $this->email,
            'contact_info' => $this->contact_info,
            'manager_id' => $this->manager_id,
            'city_id' => $this->city_id,
            'status' => $this->status,
        ]);

        // Update institutional works
        // Delete existing relationships
        BranchInstitutionalWork::where('organization_branch_id', $branch->id)->delete();
        
        // Create new relationships
        if (!empty($this->selectedInstitutionalWorks)) {
            foreach ($this->selectedInstitutionalWorks as $workId) {
                BranchInstitutionalWork::create([
                    'organization_branch_id' => $branch->id,
                    'institutional_work_id' => $workId,
                ]);
            }
        }

        session()->flash('message', 'تم تحديث الفرع بنجاح');
        $this->closeModal();
    }

    public function delete($id)
    {
        $branch = OrganizationBranche::findOrFail($id);
        
        // Delete institutional work relationships
        BranchInstitutionalWork::where('organization_branch_id', $id)->delete();
        
        // Delete branch
        $branch->delete();
        
        session()->flash('message', 'تم حذف الفرع بنجاح');
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $branches = OrganizationBranche::where('organization_id', $organizationId)
            ->with('institutionalWorks.institutionalWork')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('address', 'like', '%' . $this->search . '%')
                      ->orWhere('city', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        $cities = City::all();
        $managers = User::whereHas('organizations', function($query) use ($organizationId) {
            $query->where('organization_id', $organizationId);
        })->get();
        
        // Get all active institutional works
        $institutionalWorks = get_take_InstitutionalWork();
        
        return view('livewire.employee.branches', [
            'branches' => $branches,
            'cities' => $cities,
            'managers' => $managers,
            'institutionalWorks' => $institutionalWorks,
        ])->layout('components.layouts.employee');
    }
}


// branche_number
