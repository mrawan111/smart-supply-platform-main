<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\WeeklyCoverage;
use App\Models\OrganizationBranche as OrganizationBranch;
use App\Models\City;
use Illuminate\Support\Facades\DB;

class EmployeeWeeklyCoverage extends Component
{
    use WithPagination;

    public $showModal = false;
    public $isEdit = false;
    public $coverageId;
    
    // Form fields
    public $city_id;
    public $day_of_week;
    public $coverage_from;
    public $coverage_to;
    public $latitude;
    public $longitude;
    public $address;
    public $is_active = true;
    public $branch_id;
    public $distance; // Coverage radius in km
    
    // Search and filters
    public $search = '';
    public $filterDay = '';
    public $filterCity = '';
    public $filterStatus = '';
    public $filterBranch = ''; // Added branch filter

    protected $rules = [
        'city_id' => 'nullable|exists:cities,id',
        'day_of_week' => 'required|integer|between:1,7',
        'coverage_from' => 'required|date_format:H:i',
        'coverage_to' => 'required|date_format:H:i|after:coverage_from',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'address' => 'nullable|string|max:500',
        'is_active' => 'boolean',
        'branch_id' => 'required|exists:organization_branches,id',
        'distance' => 'nullable|integer|min:1|max:100', // Coverage radius in km
    ];

    public function render()
    {
        $organizationId = auth()->user()->organizations()->first()->id;

        $coverages = WeeklyCoverage::where('organization_id', $organizationId)
            ->with(['city', 'branch'])
            ->when($this->search, function($query) {
                $query->where('address', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterDay, function($query) {
                $query->where('day_of_week', $this->filterDay);
            })
            ->when($this->filterCity, function($query) {
                $query->where('city_id', $this->filterCity);
            })
            ->when($this->filterStatus !== '', function($query) {
                $query->where('is_active', $this->filterStatus);
            })
            ->when($this->filterBranch, function($query) {
                $query->where('branch_id', $this->filterBranch);
            })
            ->orderBy('day_of_week')
            ->orderBy('coverage_from')
            ->paginate(10);

        $cities = City::orderBy('name')->get();
        $branches = OrganizationBranch::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $days = [
            1 => translate_inc('saturday'),
            2 => translate_inc('sunday'),
            3 => translate_inc('monday'),
            4 => translate_inc('tuesday'),
            5 => translate_inc('wednesday'),
            6 => translate_inc('thursday'),
            7 => translate_inc('friday'),
        ];

        return view('livewire.employee.employee-weekly-coverage', [
            'coverages' => $coverages,
            'cities' => $cities,
            'branches' => $branches,
            'days' => $days,
        ])->layout('components.layouts.employee');
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->dispatch('modalOpened');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'isEdit',
            'coverageId',
            'city_id',
            'day_of_week',
            'coverage_from',
            'coverage_to',
            'latitude',
            'longitude',
            'address',
            'is_active',
            'branch_id',
            'distance',
        ]);
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $organizationId = auth()->user()->organizations()->first()->id;

            $coverage = WeeklyCoverage::create([
                'organization_id' => $organizationId,
                'city_id' => $this->city_id,
                'day_of_week' => $this->day_of_week,
                'coverage_from' => $this->coverage_from,
                'coverage_to' => $this->coverage_to,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'address' => $this->address,
                'is_active' => $this->is_active,
                'branch_id' => $this->branch_id,
                'distance' => $this->distance, // Coverage radius
            ]);

            DB::commit();

            session()->flash('message', translate_inc('coverage_added_successfully'));
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('error_adding_coverage') . ': ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $coverage = WeeklyCoverage::with('branch')->findOrFail($id);

        $this->isEdit = true;
        $this->coverageId = $coverage->id;
        $this->city_id = $coverage->city_id;
        $this->day_of_week = $coverage->day_of_week;
        $this->coverage_from = $coverage->coverage_from;
        $this->coverage_to = $coverage->coverage_to;
        $this->latitude = $coverage->latitude;
        $this->longitude = $coverage->longitude;
        $this->address = $coverage->address;
        $this->is_active = $coverage->is_active;
        $this->branch_id = $coverage->branch_id;
        $this->distance = $coverage->distance;

        $this->showModal = true;
        $this->dispatch('modalOpened');
    }

    public function update()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $coverage = WeeklyCoverage::findOrFail($this->coverageId);

            $coverage->update([
                'city_id' => $this->city_id,
                'day_of_week' => $this->day_of_week,
                'coverage_from' => $this->coverage_from,
                'coverage_to' => $this->coverage_to,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'address' => $this->address,
                'is_active' => $this->is_active,
                'branch_id' => $this->branch_id,
                'distance' => $this->distance, // Coverage radius
            ]);

            DB::commit();

            session()->flash('message', translate_inc('coverage_updated_successfully'));
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('error_updating_coverage'));
        }
    }

    public function delete($id)
    {
        try {
            $coverage = WeeklyCoverage::findOrFail($id);
            $coverage->delete();

            session()->flash('message', translate_inc('coverage_deleted_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_coverage'));
        }
    }

    public function toggleStatus($id)
    {
        try {
            $coverage = WeeklyCoverage::findOrFail($id);
            $coverage->update(['is_active' => !$coverage->is_active]);

            session()->flash('message', translate_inc('status_updated_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_status'));
        }
    }
}