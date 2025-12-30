
<!-- Delete Confirmation Modal -->
@if($showDeleteModal && $selectedBranch)
<div class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0, 0, 0, 0.75);">
<div class="flex items-center justify-center min-h-screen px-3 sm:px-4 pt-4 pb-20 text-center sm:p-0">
<div class="relative bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full sm:my-8 sm:max-w-lg border-2 border-red-500/30">
<div class="px-4 sm:px-8 py-4 sm:py-6">
<div class="flex items-start sm:items-center gap-3 sm:gap-4 mb-4 sm:mb-6">
<div class="h-12 w-12 sm:h-16 sm:w-16 rounded-xl sm:rounded-2xl bg-red-500/20 flex items-center justify-center flex-shrink-0">
    <svg class="w-7 h-7 sm:w-10 sm:h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
    </svg>
</div>
<div>
    <h3 class="text-xl sm:text-2xl font-black text-white">{{ translate_inc('delete_branch') }}</h3>
    <p class="text-white/60 text-sm sm:text-base mt-1">{{ translate_inc('action_cannot_be_undone') }}</p>
</div>
</div>

<div class="bg-white/5 rounded-lg sm:rounded-xl p-3 sm:p-4 mb-4 sm:mb-6">
<p class="text-white text-sm sm:text-base">
    {{ translate_inc('delete_branch_confirmation') }}
    <span class="font-bold">{{ localize($selectedBranch->name) ?? '' }}</span>?
</p>
</div>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
<button wire:click="closeModals" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base transition-all order-2 sm:order-1">
{{ translate_inc('cancel') }}
</button>
<button wire:click="delete" 
class="w-full sm:w-auto px-6 sm:px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg sm:rounded-xl font-bold text-sm sm:text-base shadow-lg transition-all transform hover:scale-105 order-1 sm:order-2">
{{ translate_inc('delete_branch') }}
</button>
</div>
</div>
</div>
</div>
</div>
@endif