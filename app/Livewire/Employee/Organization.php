<?php
namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\Organization as OrganizationCo;
use App\Models\OrganizationBranche;
use App\Models\OrganizationUser;
use App\Models\User;
use App\Models\SupplierRole;
use App\Models\City;
use App\Models\InstitutionalWork;
use App\Models\BranchInstitutionalWork;
use Illuminate\Support\Facades\Auth;

class Organization extends Component
{
    public $currentTab = 'organization';
    public $organization;
    public $branches;
    public $employees;
    public $availableUsers;
    public $roles = [];
    public $cities;
    public $organization_number;
    public $branche_number;
    // 

    // google_map link 
    public $google_map;
    public $latitude, $longitude;
    public $institutionalWorks;

    // Organization Form
    public $form = [
        'name_ar' => '',
        'name_en' => '',
        'description_ar' => '',
        'description_en' => '',
        'type' => 'company',
        'organization_number'=>0,
        'email' => '',
        'phone' => '',
        'address' => '',
        'tax_number' => '',
    ];
    
    // Branch Form
    public $branchForm = [
        'id' => null,
        'name_ar' => '',
        'name_en' => '',
        'description_ar' => '',
        'description_en' => '',
        'city_id' => '',
        'address' => '',
        'phone' => '',
        'email' => '',
        'branche_number'=>0,
        'manager_id' => '',
        'latitude' => '',
        'longitude' => '',
        'status' => 'active',
        'selectedInstitutionalWorks' => [],
    ];
    
    // Employee Form
    public $employeeForm = [
        'user_id' => '',
        'branch_id' => '',
        'supplier_role_id' => '',
        'status' => 'active',
    ];

    public function mount()
    {
        $this->loadOrganization();
        $this->loadBranches();
        $this->loadEmployees();
        $this->loadAvailableUsers();
        $this->loadRoles();
        $this->loadCities();
        $this->loadInstitutionalWorks();
    }

    public function loadOrganization()
    {
        
        $this->organization = OrganizationCo::where('owner_id', Auth::id())
            ->orWhereHas('users', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->first();
            // dd($this->organization->organization_number);
        if ($this->organization) {
            $this->form = [
                'name_ar' => $this->organization->name['ar'] ?? '',
                'name_en' => $this->organization->name['en'] ?? '',
                'description_ar' => $this->organization->description['ar'] ?? '',
                'description_en' => $this->organization->description['en'] ?? '',
                'type' => $this->organization->type,
                'email' => $this->organization->email,
                'organization_number' => $this->organization->organization_number,
                'phone' => $this->organization->phone,
                'address' => $this->organization->address,
                'tax_number' => $this->organization->tax_number,
            ];
        }
    }

    public function loadBranches()
    {
        if ($this->organization) {
            $this->branches = OrganizationBranche::where('organization_id', $this->organization->id)
                ->with(['city', 'manager', 'institutionalWorks.institutionalWork'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $this->branches = collect();
        }
    }

    public function loadEmployees()
    {
        if ($this->organization) {
            $this->employees = OrganizationUser::where('organization_id', $this->organization->id)
                ->with(['user', 'branch', 'supplierRole'])
                ->orderBy('created_at', 'desc')
                ->get();

        } else {
            $this->employees = collect();
        }
 
    }

    public function loadAvailableUsers()
    {
        if ($this->organization) {
            $existingUserIds = $this->employees->pluck('user_id')->toArray();
            $this->availableUsers = User::whereNotIn('id', $existingUserIds)
                ->where('id', '!=', Auth::id())
                ->get();
        } else {
            $this->availableUsers = User::where('id', '!=', Auth::id())->get();
        }
    }

    public function loadRoles()
    {
        if ($this->organization) {
            $this->roles = SupplierRole::where('organization_id', $this->organization->id)->get();
        } else {
            $this->roles = collect();
        }
    }

    public function loadCities()
    {
        $this->cities = get_full_cities();
    }

    public function loadInstitutionalWorks()
    {
        $this->institutionalWorks = get_take_InstitutionalWork();
    }

    // public function saveOrganization()
    // {
    //     $this->validate([
    //         'form.name_ar' => 'required|string|max:255',
    //         'form.name_en' => 'required|string|max:255',
    //         'form.type' => 'required|in:supplier,company,agency',
    //         // 'organization_number'=>
    //         'form.email' => 'nullable|email',
    //         'form.phone' => 'nullable|string',
    //     ]);

    //     $data = [
    //         'name' => [
    //             'ar' => $this->form['name_ar'],
    //             'en' => $this->form['name_en']
    //         ],
    //         'description' => [
    //             'ar' => $this->form['description_ar'] ?? '',
    //             'en' => $this->form['description_en'] ?? ''
    //         ],
    //         'type' => $this->form['type'],
    //         'email' => $this->form['email'],
    //         // organization_number
    //         'phone' => $this->form['phone'],
    //         'address' => $this->form['address'],
    //         'tax_number' => $this->form['tax_number'],
    //     ];

    //     if ($this->organization) {
    //         $this->organization->update($data);
    //         session()->flash('message', translate_inc('organization_updated_successfully'));
    //     } else {
    //         $data['owner_id'] = Auth::id();
    //         $data['status'] = 'pending';
    //         $this->organization = OrganizationCo::create($data);
    //         session()->flash('message', translate_inc('organization_created_successfully'));
    //     }

    //     $this->loadOrganization();
    //     $this->loadBranches();
    // }
public function saveOrganization()
{
    $this->validate([
        'form.name_ar' => 'required|string|max:255',
        'form.name_en' => 'required|string|max:255',
        'form.type' => 'required|in:supplier,company,agency',
        'form.email' => 'nullable|email',
        'form.phone' => 'nullable|string',
        'form.organization_number' => 'nullable|string|unique:organizations,organization_number,' . ($this->organization->id ?? 'NULL'),
    ]);

    $data = [
        'name' => [
            'ar' => $this->form['name_ar'],
            'en' => $this->form['name_en'],
        ],
        'description' => [
            'ar' => $this->form['description_ar'] ?? '',
            'en' => $this->form['description_en'] ?? '',
        ],
        'type'        => $this->form['type'],
        'email'       => $this->form['email'],
        'phone'       => $this->form['phone'],
        'address'     => $this->form['address'],
        'tax_number'  => $this->form['tax_number'],
        'organization_number' => $this->form['organization_number'], // <-- editable now
    ];

    if ($this->organization) {
        $this->organization->update($data);
        session()->flash('message', translate_inc('organization_updated_successfully'));
    } else {
        $data['owner_id'] = Auth::id();
        $data['status']   = 'pending';

        $this->organization = OrganizationCo::create($data);
        session()->flash('message', translate_inc('organization_created_successfully'));
    }

    $this->loadOrganization();
    $this->loadBranches();
}

    public function deleteOrganization()
    {
        if ($this->organization && $this->organization->owner_id === Auth::id()) {
            $this->organization->delete();
            $this->organization = null;
            $this->resetForm();
            $this->loadBranches();
            $this->loadEmployees();
            session()->flash('message', translate_inc('organization_deleted_successfully'));
        }
    }

    // public function saveBranch()
    // {
    //     if (!$this->organization) {
    //         session()->flash('error', translate_inc('create_organization_first'));
    //         return;
    //     }

    //     $this->validate([
    //         'branchForm.name_ar' => 'required|string|max:255',
    //         'branchForm.name_en' => 'required|string|max:255',
    //         'branchForm.city_id' => 'nullable|exists:cities,id',
    //         'branchForm.latitude' => 'nullable|numeric|between:-90,90',
    //         'branchForm.longitude' => 'nullable|numeric|between:-180,180',
    //         'branchForm.selectedInstitutionalWorks' => 'nullable|array',
    //         'branchForm.selectedInstitutionalWorks.*' => 'exists:institutional_works,id',
    //         'branchForm.branche_number' => ,
    //     ]);

    //     $data = [
    //         'organization_id' => $this->organization->id,
    //         'name' => [
    //             'ar' => $this->branchForm['name_ar'],
    //             'en' => $this->branchForm['name_en']
    //         ],
    //         'description' => [
    //             'ar' => $this->branchForm['description_ar'] ?? '',
    //             'en' => $this->branchForm['description_en'] ?? ''
    //         ],
    //         'city_id' => $this->branchForm['city_id'] ?: null,
    //         'address' => $this->branchForm['address'],
    //         'phone' => $this->branchForm['phone'],
    //         'email' => $this->branchForm['email'],
    //         'manager_id' => $this->branchForm['manager_id'] ?: null,
    //         'latitude' => $this->branchForm['latitude'] ?: null,
    //         'longitude' => $this->branchForm['longitude'] ?: null,
    //         'status' => $this->branchForm['status'],
    //     ];

    //     if ($this->branchForm['id']) {
    //         $branch = OrganizationBranche::find($this->branchForm['id']);
    //         $branch->update($data);
            
    //         // Update institutional works
    //         BranchInstitutionalWork::where('organization_branch_id', $branch->id)->delete();
            
    //         if (!empty($this->branchForm['selectedInstitutionalWorks'])) {
    //             foreach ($this->branchForm['selectedInstitutionalWorks'] as $workId) {
    //                 BranchInstitutionalWork::create([
    //                     'organization_branch_id' => $branch->id,
    //                     'institutional_work_id' => $workId,
    //                 ]);
    //             }
    //         }
            
    //         session()->flash('message', translate_inc('branch_updated_successfully'));
    //     } else {
    //         $branch = OrganizationBranche::create($data);
            
    //         // Attach institutional works
    //         if (!empty($this->branchForm['selectedInstitutionalWorks'])) {
    //             foreach ($this->branchForm['selectedInstitutionalWorks'] as $workId) {
    //                 BranchInstitutionalWork::create([
    //                     'organization_branch_id' => $branch->id,
    //                     'institutional_work_id' => $workId,
    //                 ]);
    //             }
    //         }
            
    //         session()->flash('message', translate_inc('branch_added_successfully'));
    //     }

    //     $this->resetBranchForm();
    //     $this->loadBranches();
    // }
public function saveBranch()
{
    if (!$this->organization) {
        session()->flash('error', translate_inc('create_organization_first'));
        return;
    }

    $this->validate([
        'branchForm.name_ar' => 'required|string|max:255',
        'branchForm.name_en' => 'required|string|max:255',
        'branchForm.city_id' => 'nullable|exists:cities,id',
        'branchForm.latitude' => 'nullable|numeric|between:-90,90',
        'branchForm.longitude' => 'nullable|numeric|between:-180,180',
        'branchForm.selectedInstitutionalWorks' => 'nullable|array',
        'branchForm.selectedInstitutionalWorks.*' => 'exists:institutional_works,id',

        // NEW VALIDATION
        'branchForm.branche_number' =>
            'nullable|string|unique:organization_branches,branche_number,' . ($this->branchForm['id'] ?? 'NULL'),
    ]);

    $data = [
        'organization_id' => $this->organization->id,
        'name' => [
            'ar' => $this->branchForm['name_ar'],
            'en' => $this->branchForm['name_en'],
        ],
        'description' => [
            'ar' => $this->branchForm['description_ar'] ?? '',
            'en' => $this->branchForm['description_en'] ?? '',
        ],
        'city_id' => $this->branchForm['city_id'] ?: null,
        'address' => $this->branchForm['address'],
        'phone' => $this->branchForm['phone'],
        'email' => $this->branchForm['email'],
        'manager_id' => $this->branchForm['manager_id'] ?: null,
        'latitude' => $this->branchForm['latitude'] ?: null,
        'longitude' => $this->branchForm['longitude'] ?: null,
        'status' => $this->branchForm['status'],

        // NEW FIELD
        'branche_number' => $this->branchForm['branche_number'],
    ];

    if ($this->branchForm['id']) {
        $branch = OrganizationBranche::find($this->branchForm['id']);
        $branch->update($data);

        BranchInstitutionalWork::where('organization_branch_id', $branch->id)->delete();

        if (!empty($this->branchForm['selectedInstitutionalWorks'])) {
            foreach ($this->branchForm['selectedInstitutionalWorks'] as $workId) {
                BranchInstitutionalWork::create([
                    'organization_branch_id' => $branch->id,
                    'institutional_work_id' => $workId,
                ]);
            }
        }

        session()->flash('message', translate_inc('branch_updated_successfully'));

    } else {
        $branch = OrganizationBranche::create($data);

        if (!empty($this->branchForm['selectedInstitutionalWorks'])) {
            foreach ($this->branchForm['selectedInstitutionalWorks'] as $workId) {
                BranchInstitutionalWork::create([
                    'organization_branch_id' => $branch->id,
                    'institutional_work_id' => $workId,
                ]);
            }
        }

        session()->flash('message', translate_inc('branch_added_successfully'));
    }

    $this->resetBranchForm();
    $this->loadBranches();
}

    public function editBranch($id)
    {
        $branch = OrganizationBranche::find($id);
        if ($branch) {
            $names = json_decode($branch->name, true);
            $descriptions = is_array($branch->description)
                ? $branch->description
                : json_decode($branch->description, true);

            $this->branchForm = [
                'id' => $branch->id,
                'name_ar' => $names['ar'] ?? '',
                'name_en' => $names['en'] ?? '',
                'description_ar' => $descriptions['ar'] ?? '',
                'description_en' => $descriptions['en'] ?? '',
                'city_id' => $branch->city_id,
                'address' => $branch->address,
                'phone' => $branch->phone,
                'email' => $branch->email,
                'branche_number' => $branch->branche_number,
                // branche_number
                'manager_id' => $branch->manager_id,
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
                'status' => $branch->status,
                'selectedInstitutionalWorks' => $branch->institutionalWorks()
                    ->pluck('institutional_work_id')
                    ->toArray(),
            ];
        }
    }

    public function deleteBranch($id)
    {
        $branch = OrganizationBranche::find($id);
        if ($branch) {
            // Delete institutional work relationships
            BranchInstitutionalWork::where('organization_branch_id', $id)->delete();
            
            // Delete branch
            $branch->delete();
        }
        
        $this->loadBranches();
        session()->flash('message', translate_inc('branch_deleted_successfully'));
    }

    public function addEmployee()
    {
        if (!$this->organization) {
            session()->flash('error', translate_inc('create_organization_first'));
            return;
        }

        $this->validate([
            'employeeForm.user_id' => 'required|exists:users,id',
        ]);

        OrganizationUser::create([
            'organization_id' => $this->organization->id,
            'user_id' => $this->employeeForm['user_id'],
            'branch_id' => $this->employeeForm['branch_id'] ?: null,
            'supplier_role_id' => $this->employeeForm['supplier_role_id'] ?: null,
            'status' => $this->employeeForm['status'],
        ]);

        $this->resetEmployeeForm();
        $this->loadEmployees();
        $this->loadAvailableUsers();
        session()->flash('message', translate_inc('employee_added_successfully'));
    }

    public function removeEmployee($id)
    {
        OrganizationUser::find($id)?->delete();
        $this->loadEmployees();
        $this->loadAvailableUsers();
        session()->flash('message', translate_inc('employee_removed_successfully'));
    }

    public function resetForm()
    {
        $this->form = [
            'name_ar' => '',
            'name_en' => '',
            'description_ar' => '',
            'description_en' => '',
            'type' => 'company',
            'organization_number'=>0,
            'email' => '',
            'phone' => '',
            'address' => '',
            'tax_number' => '',
        ];
    }

    public function resetBranchForm()
    {
        $this->branchForm = [
            'id' => null,
            'name_ar' => '',
            'name_en' => '',
            'description_ar' => '',
            'description_en' => '',
            'city_id' => '',
            'branche_number'=>0,
            'address' => '',
            'phone' => '',
            'email' => '',
            'manager_id' => '',
            'latitude' => '',
            'longitude' => '',
            'status' => 'active',
            'selectedInstitutionalWorks' => [],
        ];
    }

    public function resetEmployeeForm()
    {
        $this->employeeForm = [
            'user_id' => '',
            'branch_id' => '',
            'supplier_role_id' => '',
            'status' => 'active',
        ];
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
    public function render()
    {
        return view('livewire.employee.organization')
            ->layout('components.layouts.employee');
    }
}