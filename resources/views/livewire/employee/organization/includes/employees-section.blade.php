{{-- Employees Section --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Employees List -->
    <div class="lg:col-span-2 space-y-6">
        @forelse($employees as $employee)
        <div class="group bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 hover:shadow-purple-500/20 transition-all duration-500 border border-white/20 hover:border-purple-400/50 hover:scale-105">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-5 flex-1">
                    <div class="relative">
                        <div class="h-20 w-20 rounded-3xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white font-black text-3xl shadow-2xl">
                            {{ substr($employee->user->name ?? 'U', 0, 2) }}
                        </div>
                        <div class="absolute -bottom-2 -right-2 h-6 w-6 rounded-full {{ $employee->status === 'active' ? 'bg-green-400' : ($employee->status === 'pending' ? 'bg-yellow-400' : 'bg-gray-400') }} border-4 border-slate-900"></div>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-2xl font-black text-white mb-2">{{ $employee->user->name ?? translate_inc('user') }}</h4>
                        <p class="text-base text-white/70 mb-3">{{ $employee->user->email ?? '' }}</p>
                        <div class="flex flex-wrap gap-2">
                            @if($employee->branch)
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-500/20 text-blue-300 text-xs rounded-lg font-bold backdrop-blur-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                {{ localize($employee->branch->name) ?? translate_inc('branch') }}
                            </span>
                            @endif
                            @if($employee->supplierRole)
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-purple-500/20 text-purple-300 text-xs rounded-lg font-bold backdrop-blur-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                {{ localize($employee->supplierRole->name) ?? translate_inc('role') }}
                            </span>
                            @endif
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold backdrop-blur-sm
                                {{ $employee->status === 'active' ? 'bg-green-500/20 text-green-300' : ($employee->status === 'pending' ? 'bg-yellow-500/20 text-yellow-300' : 'bg-gray-500/20 text-gray-300') }}">
                                {{ $employee->status === 'active' ? translate_inc('active') : ($employee->status === 'pending' ? translate_inc('pending') : translate_inc('inactive')) }}
                            </span>
                        </div>
                    </div>
                </div>
                <button wire:click="removeEmployee({{ $employee->id }})" wire:confirm="{{ translate_inc('are_you_sure') }}"
                    class="p-4 bg-red-500/20 text-red-300 rounded-2xl hover:bg-red-500/30 hover:scale-110 transition-all ml-4 backdrop-blur-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        @empty
        <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-20 text-center border border-white/20">
            <div class="text-9xl mb-8 animate-bounce">👥</div>
            <h3 class="text-4xl font-black text-white mb-4">{{ translate_inc('no_employees_yet') }}</h3>
            <p class="text-white/70 text-xl">{{ translate_inc('start_by_adding_employees') }}</p>
        </div>
        @endforelse
    </div>

    <!-- Add Employee Form -->
    <div class="bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl p-8 sticky top-8 h-fit border border-white/20">
        <div class="flex items-center gap-4 mb-8">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl shadow-2xl">
                👤
            </div>
            <h3 class="text-2xl font-black text-white">{{ translate_inc('add_employee') }}</h3>
        </div>
        
        <form wire:submit.prevent="addEmployee" class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('user') }} *</label>
                <select wire:model="employeeForm.user_id" 
                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                    <option value="" class="bg-slate-800">{{ translate_inc('select_user') }}</option>
                    @foreach($employees as $user)
                    <option value="{{ $user->user_id }}" class="bg-slate-800">{{ $user->user?->name??'' }} - ({{ $user->user?->number??'' }} ) - {{ $user->user?->email??'' }}</option>
                    @endforeach
                </select>
                @error('employeeForm.user_id') <span class="text-red-300 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('branch') }}</label>
                <select wire:model="employeeForm.branch_id" 
                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                    <option value="" class="bg-slate-800">{{ translate_inc('no_branch') }}</option>
                    @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" class="bg-slate-800">{{ localize($branch->name) ?? translate_inc('branch') }}.   ({{ $branch->branche_number??'' }}) </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('job_role') }}</label>
                <select wire:model="employeeForm.supplier_role_id" 
                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                    <option value="" class="bg-slate-800">{{ translate_inc('no_role') }}</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" class="bg-slate-800">{{ localize($role->name) ?? translate_inc('role') }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-white mb-2">{{ translate_inc('status') }}</label>
                <select wire:model="employeeForm.status" 
                    class="w-full px-5 py-3.5 bg-white/10 border-2 border-white/20 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-500/30 transition-all font-semibold text-white backdrop-blur-xl">
                    <option value="active" class="bg-slate-800">✅ {{ translate_inc('active') }}</option>
                    <option value="pending" class="bg-slate-800">⏳ {{ translate_inc('pending') }}</option>
                    <option value="inactive" class="bg-slate-800">❌ {{ translate_inc('inactive') }}</option>
                </select>
            </div>

            <button type="submit" 
                class="w-full px-5 py-4 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-600 text-white rounded-xl font-black hover:shadow-2xl hover:scale-105 transition-all">
                {{ translate_inc('add_employee') }}
            </button>
        </form>
    </div>
</div>