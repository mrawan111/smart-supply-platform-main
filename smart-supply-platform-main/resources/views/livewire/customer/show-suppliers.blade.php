<div>
     <main class="px-4 lg:px-8 py-8">
        @livewire('customer.supplier.header', ['id' => $organization->id], key($organization->id))
    

 
        <!-- Tabs -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
            <div class="border-b border-gray-200 px-6">
                <div class="flex gap-6 overflow-x-auto custom-scrollbar">
                    <button onclick="switchTab('products')" class="tab-button py-4 px-2 font-bold text-gray-700 hover:text-purple-600 transition-all whitespace-nowrap tab-active">
                        {{ translate_inc('products') }} ({{ $organization->products()->count() }})
                    </button>
                    <button onclick="switchTab('about')" class="tab-button py-4 px-2 font-bold text-gray-700 hover:text-purple-600 transition-all whitespace-nowrap">
                        {{ translate_inc('about_supplier') }}
                    </button>
                    <button onclick="switchTab('reviews')" class="tab-button py-4 px-2 font-bold text-gray-700 hover:text-purple-600 transition-all whitespace-nowrap">
                        {{ translate_inc('reviews') }} ({{ $organization->reviews()->count() }})
                    </button>
                    <button onclick="switchTab('policies')" class="tab-button py-4 px-2 font-bold text-gray-700 hover:text-purple-600 transition-all whitespace-nowrap">
                        {{ translate_inc('policies') }}
                    </button>
                     <button onclick="switchTab('our-branches')" class="tab-button py-4 px-2 font-bold text-gray-700 hover:text-purple-600 transition-all whitespace-nowrap">
                        {{ translate_inc('our-branches') }}
                    </button>
                </div>
            </div>

            <!-- Products Tab -->
            <div id="products-tab" class="p-6">
                        @livewire('customer.supplier.products', ['organization' =>  $organization])

            </div>

            <!-- About Tab -->
            <div id="about-tab" class="p-6 hidden">
                
                        @livewire('customer.supplier.about', ['organization_id' => $organization->id], key($organization->id))

               
            </div>

            <!-- Reviews Tab -->
            <div id="reviews-tab" class="p-6 hidden">
                                       @livewire('customer.supplier.reviews', ['organization' =>  $organization])
 
            </div>

            <!-- Policies Tab -->
            <div id="policies-tab" class="p-6 hidden">
                
                                        @livewire('customer.supplier.policies', ['organization_id' => $organization->id], key($organization->id))

            </div>

            {{-- our-branches --}}

             <div id="our-branches-tab" class="p-6 hidden">
                
                                        @livewire('customer.supplier.our-branches', ['organization_id' => $organization->id], key($organization->id))

            </div>
        </div>
    </main>  {{-- Nothing in the world is as soft and yielding as water. --}}


    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const allDropdowns = document.querySelectorAll('[id$="-dropdown"]');
            
            allDropdowns.forEach(d => {
                if (d.id !== id) d.classList.add('hidden');
            });
            
            dropdown.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const isToggle = event.target.closest('[data-dropdown-toggle]');
            if (!isToggle) {
                document.querySelectorAll('[id$="-dropdown"]').forEach(d => {
                    d.classList.add('hidden');
                });
            }
        });

        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('[id$="-tab"]').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('tab-active');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.remove('hidden');
            
            // Add active class to clicked button
            event.target.classList.add('tab-active');
        }
    </script>
</div>
