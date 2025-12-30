{{-- /Users/marcel/Documents/projects/smart-supply-platform/resources/views/livewire/employee/organization.blade.php --}}
{{-- employee/organization-section --}}
<div>
    <main class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 px-4 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            @include('livewire.employee.organization.includes.header')
            
            @include('livewire.employee.organization.includes.messages')
            
            @include('livewire.employee.organization.includes.tabs')
            
            <!-- Dynamic Content Based on Tab -->
            @if($currentTab === 'organization')
                @include('livewire.employee.organization.includes.organization-form')
                
            @elseif($currentTab === 'branches')
                @include('livewire.employee.organization.includes.branches-section')
                
            @else
                @include('livewire.employee.organization.includes.employees-section')
            @endif

        </div>
    </main>

    <!-- Scripts -->
    @include('livewire.employee.organization.includes.scripts')
</div>