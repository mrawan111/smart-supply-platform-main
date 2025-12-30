<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\WeeklyCoverage;
use App\Models\OrganizationBranche as OrganizationBranch;

class EmployeeShowWeeklyCoverage extends Component
{
    public $coverageId;
    public $coverage;
    public $nearbyBranches = [];
    public $selectedRadius = 5; // km for searching nearby branches
    public $availableCoverages = []; // Other coverages for the same branch

    public function mount($id)
    {
        $this->coverageId = $id;
        $this->loadCoverage();
        $this->calculateNearbyBranches();
        $this->loadRelatedCoverages();
    }

    public function loadCoverage()
    {
        $organizationId = auth()->user()->organizations()->first()->id;
        
        $this->coverage = WeeklyCoverage::where('id', $this->coverageId)
            ->where('organization_id', $organizationId)
            ->with(['city', 'branch'])
            ->firstOrFail();
    }

    public function loadRelatedCoverages()
    {
        if (!$this->coverage->branch_id) {
            return;
        }

        $this->availableCoverages = WeeklyCoverage::where('organization_id', $this->coverage->organization_id)
            ->where('branch_id', $this->coverage->branch_id)
            ->where('id', '!=', $this->coverageId)
            ->with('city')
            ->orderBy('day_of_week')
            ->orderBy('coverage_from')
            ->get()
            ->toArray();
    }

    public function calculateNearbyBranches()
    {
        $organizationId = auth()->user()->organizations()->first()->id;
        
        $branches = OrganizationBranch::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $this->nearbyBranches = $branches->map(function($branch) {
            $distance = $this->calculateDistance(
                $this->coverage->latitude,
                $this->coverage->longitude,
                $branch->latitude,
                $branch->longitude
            );

            return [
                'branch' => $branch,
                'distance' => $distance,
                'is_current' => $branch->id === $this->coverage->branch_id,
                'coverage_count' => WeeklyCoverage::where('branch_id', $branch->id)->count()
            ];
        })
        ->filter(function($item) {
            return $item['distance'] <= $this->selectedRadius && !$item['is_current'];
        })
        ->sortBy('distance')
        ->values()
        ->toArray();
    }

    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return round($distance, 2);
    }

    public function updatedSelectedRadius()
    {
        $this->calculateNearbyBranches();
    }

    public function changeBranch($branchId)
    {
        try {
            $this->coverage->update([
                'branch_id' => $branchId,
            ]);

            $this->loadCoverage();
            $this->calculateNearbyBranches();
            $this->loadRelatedCoverages();
            
            session()->flash('message', translate_inc('branch_changed_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_changing_branch'));
        }
    }

    public function render()
    {
        $days = [
            1 => translate_inc('saturday'),
            2 => translate_inc('sunday'),
            3 => translate_inc('monday'),
            4 => translate_inc('tuesday'),
            5 => translate_inc('wednesday'),
            6 => translate_inc('thursday'),
            7 => translate_inc('friday'),
        ];

        return view('livewire.employee.employee-show-weekly-coverage', [
            'days' => $days,
        ])->layout('components.layouts.employee');
    }
}