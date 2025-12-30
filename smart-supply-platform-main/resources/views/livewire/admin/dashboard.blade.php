<div>
  <div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('dashboard') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('overview_statistics') }} </p>
            </div>
            <div class="text-6xl">📊</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 mb-6 shadow-xl">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Organization Filter -->
            <div>
                <label class="block text-white mb-2 font-semibold">{{ translate_inc('organization') }}</label>
                <select wire:model.live="selectedOrganization" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_organizations') }}</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ localize($org->name) }} ({{ $org->organization_number }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Filter -->
            <div>
                <label class="block text-white mb-2 font-semibold">{{ translate_inc('time_period') }}</label>
                <select wire:model.live="dateFilter" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="today">{{ translate_inc('today') }}</option>
                    <option value="week">{{ translate_inc('this_week') }}</option>
                    <option value="month">{{ translate_inc('this_month') }}</option>
                    <option value="year">{{ translate_inc('this_year') }}</option>
                    <option value="all">{{ translate_inc('all_time') }}</option>
                </select>
            </div>

            <!-- Branch Filter -->
            <div>
                <label class="block text-white mb-2 font-semibold">{{ translate_inc('branch') }}</label>
                <select wire:model.live="selectedBranch" 
                    class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">{{ translate_inc('all_branches') }}</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ localize($branch->name) }} ({{ $branch->branche_number }})</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Statistics Cards - First Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <!-- Total Organizations -->
        <div class="bg-gradient-to-br from-indigo-500/20 to-indigo-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-indigo-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">🏢</div>
                <div class="bg-indigo-500/30 text-indigo-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('organizations') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalOrganizations) }}</h3>
            <p class="text-sm text-gray-400">{{ translate_inc('active') }}</p>
        </div>

        <!-- Total Orders -->
        <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-blue-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">📦</div>
                <div class="bg-blue-500/30 text-blue-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('orders') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalOrders) }}</h3>
            <div class="flex gap-4 text-sm">
                <span class="text-yellow-400">⏳ {{ $pendingOrders }}</span>
                <span class="text-green-400">✓ {{ $completedOrders }}</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-green-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">💰</div>
                <div class="bg-green-500/30 text-green-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('revenue') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalRevenue, 2) }}</h3>
            <div class="flex gap-4 text-sm">
                <span class="text-green-400">✓ {{ number_format($totalPaid, 2) }}</span>
                <span class="text-red-400">⏳ {{ number_format($totalUnpaid, 2) }}</span>
            </div>
        </div>

        <!-- Products & Stock -->
        <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-purple-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">📦</div>
                <div class="bg-purple-500/30 text-purple-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('products') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalProducts) }}</h3>
            <div class="flex gap-4 text-sm">
                <span class="text-red-400 animate-pulse">⚠️ {{ $lowStockCount }}</span>
            </div>
        </div>

        <!-- Customers -->
        <div class="bg-gradient-to-br from-orange-500/20 to-orange-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-orange-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">👥</div>
                <div class="bg-orange-500/30 text-orange-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('customers') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalCustomers) }}</h3>
            <div class="flex gap-4 text-sm">
                <span class="text-blue-400">💼 {{ $activeJobOffers }}</span>
            </div>
        </div>
    </div>

    <!-- Visitor Statistics Cards - Second Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Visitors -->
        <div class="bg-gradient-to-br from-cyan-500/20 to-cyan-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-cyan-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">👁️</div>
                <div class="bg-cyan-500/30 text-cyan-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('visitors') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($totalVisitors) }}</h3>
            <p class="text-sm text-gray-400">{{ translate_inc('total_visits') }}</p>
        </div>

        <!-- Today Visitors -->
        <div class="bg-gradient-to-br from-teal-500/20 to-teal-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-teal-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">📅</div>
                <div class="bg-teal-500/30 text-teal-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('today') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($todayVisitors) }}</h3>
            <p class="text-sm text-gray-400">{{ translate_inc('today_visits') }}</p>
        </div>

        <!-- Unique Visitors -->
        <div class="bg-gradient-to-br from-pink-500/20 to-pink-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-pink-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">✨</div>
                <div class="bg-pink-500/30 text-pink-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('unique') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($uniqueVisitors) }}</h3>
            <p class="text-sm text-gray-400">{{ translate_inc('unique_visitors') }}</p>
        </div>

        <!-- Bot Visitors -->
        <div class="bg-gradient-to-br from-rose-500/20 to-rose-600/20 backdrop-blur-lg rounded-2xl p-6 shadow-xl border border-rose-500/30">
            <div class="flex items-center justify-between mb-4">
                <div class="text-4xl">🤖</div>
                <div class="bg-rose-500/30 text-rose-200 px-3 py-1 rounded-full text-sm">
                    {{ translate_inc('bots') }}
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-2">{{ number_format($botVisitors) }}</h3>
            <p class="text-sm text-gray-400">{{ translate_inc('bot_visits') }}</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Orders Chart -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>📈</span>
                {{ translate_inc('orders_trend') }}
            </h3>
            <div class="h-64">
                @if(count($ordersChartData) > 0)
                    <canvas id="ordersChart"></canvas>
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>💵</span>
                {{ translate_inc('revenue_trend') }}
            </h3>
            <div class="h-64">
                @if(count($revenueChartData) > 0)
                    <canvas id="revenueChart"></canvas>
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Visitors Chart -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>👁️</span>
                {{ translate_inc('visitors_trend') }}
            </h3>
            <div class="h-64">
                @if(count($visitorsChartData) > 0)
                    <canvas id="visitorsChart"></canvas>
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Visitor Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Top Countries -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>🌍</span>
                {{ translate_inc('top_countries') }}
            </h3>
            <div class="space-y-3">
                @forelse($topCountries as $country)
                    <div class="bg-slate-700/30 rounded-xl p-4 flex items-center justify-between">
                        <span class="text-white font-semibold">{{ $country->country ?? 'Unknown' }}</span>
                        <span class="text-cyan-400">{{ number_format($country->count) }}</span>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Device Stats -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>📱</span>
                {{ translate_inc('devices') }}
            </h3>
            <div class="space-y-3">
                @forelse($deviceStats as $device)
                    <div class="bg-slate-700/30 rounded-xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">
                                @if($device->device === 'mobile') 📱
                                @elseif($device->device === 'tablet') 📲
                                @elseif($device->device === 'desktop') 💻
                                @else 🖥️
                                @endif
                            </span>
                            <span class="text-white font-semibold">{{ ucfirst($device->device ?? 'Unknown') }}</span>
                        </div>
                        <span class="text-purple-400">{{ number_format($device->count) }}</span>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Browser Stats -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>🌐</span>
                {{ translate_inc('browsers') }}
            </h3>
            <div class="space-y-3">
                @forelse($browserStats as $browser)
                    <div class="bg-slate-700/30 rounded-xl p-4 flex items-center justify-between">
                        <span class="text-white font-semibold">{{ $browser->browser ?? 'Unknown' }}</span>
                        <span class="text-blue-400">{{ number_format($browser->count) }}</span>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Pages -->
    <div class="grid grid-cols-1 mb-8">
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>📄</span>
                {{ translate_inc('top_pages') }}
            </h3>
            <div class="space-y-3">
                @forelse($topPages as $page)
                    <div class="bg-slate-700/30 rounded-xl p-4 flex items-center justify-between">
                        <span class="text-white truncate flex-1">{{ $page->page }}</span>
                        <span class="text-green-400 ml-4">{{ number_format($page->count) }} {{ translate_inc('visits') }}</span>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Products & Recent Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Top Products -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>🏆</span>
                {{ translate_inc('top_selling_products') }}
            </h3>
            <div class="space-y-4">
                @forelse($topProducts as $product)
                    @php
                        $productName = is_string($product->name) ? json_decode($product->name, true) : $product->name;
                    @endphp
                    <div class="flex items-center gap-4 bg-slate-700/30 rounded-xl p-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ localize($productName) }}" 
                                class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-slate-600 rounded-lg flex items-center justify-center text-2xl">
                                📦
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="text-white font-semibold">{{ localize($productName) }}</h4>
                            <div class="flex gap-4 text-sm mt-1">
                                <span class="text-green-400">{{ number_format($product->total_sold) }} {{ translate_inc('sold') }}</span>
                                <span class="text-blue-400">{{ number_format($product->total_revenue, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_data_available') }}
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>🕒</span>
                {{ translate_inc('recent_orders') }}
            </h3>
            <div class="space-y-4">
                @forelse($recentOrders as $order)
                     <div class="bg-slate-700/30 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white font-semibold">#{{ $order->order_number }}</span>
                            <span class="px-3 py-1 rounded-full text-sm
                                @if($order->status === 'completed') bg-green-500/20 text-green-300
                                @elseif($order->status === 'pending') bg-yellow-500/20 text-yellow-300
                                @elseif($order->status === 'processing') bg-blue-500/20 text-blue-300
                                @else bg-red-500/20 text-red-300
                                @endif">
                                {{ translate_inc($order->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">{{ localize($order->user->name ?? '') }}</span>
                            <span class="text-green-400">{{ number_format($order->price, 2) }} {{ translate_inc('currency') }}</span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $order->created_at->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_orders_yet') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Low Stock Alert & Payment Methods -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Alert -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl border-2 border-red-500/30">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span class="animate-pulse">⚠️</span>
                {{ translate_inc('low_stock_alert') }}
            </h3>
            <div class="space-y-3">
                @forelse($lowStockProducts as $stock)
                    @php
                        // FIX: Better handling of product name
                        $productName = ['en' => 'Unknown Product', 'ar' => 'منتج غير معروف'];
                        if (isset($stock->product)) {
                            if (isset($stock->product->name)) {
                                $productName = is_string($stock->product->name) 
                                    ? json_decode($stock->product->name, true) 
                                    : $stock->product->name;
                            } elseif (isset($stock->product->product_name)) {
                                $productName = is_string($stock->product->product_name) 
                                    ? json_decode($stock->product->product_name, true) 
                                    : $stock->product->product_name;
                            }
                        }

                        // FIX: Better handling of warehouse name
                        $warehouseName = ['en' => 'Unknown Warehouse', 'ar' => 'مستودع غير معروف'];
                        if (isset($stock->warehouse)) {
                            if (is_object($stock->warehouse) && isset($stock->warehouse->name)) {
                                $warehouseName = is_string($stock->warehouse->name) 
                                    ? json_decode($stock->warehouse->name, true) 
                                    : $stock->warehouse->name;
                            } elseif (is_string($stock->warehouse)) {
                                $warehouseName = json_decode($stock->warehouse, true) ?? $warehouseName;
                            }
                        }
                    @endphp
                    <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-white font-semibold">{{ localize($productName) }}</h4>
                                <p class="text-sm text-gray-400">{{ localize($warehouseName) }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-red-400 font-bold text-xl">{{ $stock->quantity ?? 0 }}</div>
                                <div class="text-xs text-gray-400">
                                    {{ translate_inc('min') }}: {{ $stock->min_threshold ?? 0 }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        ✓ {{ translate_inc('all_stock_levels_healthy') }}
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                <span>💳</span>
                {{ translate_inc('payment_methods') }}
            </h3>
            <div class="space-y-3">
                @forelse($paymentStats as $payment)
                    <div class="bg-slate-700/30 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="text-2xl">
                                    @if($payment['payment_method'] === 'cash') 💵
                                    @elseif($payment['payment_method'] === 'card') 💳
                                    @elseif($payment['payment_method'] === 'bank') 🏦
                                    @else 💰
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold">{{ translate_inc($payment['payment_method']) }}</h4>
                                    <p class="text-sm text-gray-400">{{ $payment['count'] }} {{ translate_inc('transactions') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-green-400 font-bold">{{ number_format($payment['total'], 2) }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-400 py-8">
                        {{ translate_inc('no_payment_data') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
 @push('scripts')
<script>
    let ordersChart = null;
    let revenueChart = null;
    let visitorsChart = null;

    function initializeCharts() {
        // Destroy existing charts if they exist
        if (ordersChart) {
            ordersChart.destroy();
            ordersChart = null;
        }
        if (revenueChart) {
            revenueChart.destroy();
            revenueChart = null;
        }
        if (visitorsChart) {
            visitorsChart.destroy();
            visitorsChart = null;
        }

        // Orders Chart
        const ordersData = @json($ordersChartData);
        if (ordersData.length > 0) {
            const ordersCtx = document.getElementById('ordersChart');
            if (ordersCtx) {
                ordersChart = new Chart(ordersCtx, {
                    type: 'line',
                    data: {
                        labels: ordersData.map(d => d.date),
                        datasets: [{
                            label: '{{ translate_inc("orders") }}',
                            data: ordersData.map(d => d.count),
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#9ca3af' } },
                            x: { grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#9ca3af' } }
                        }
                    }
                });
            }
        }

        // Revenue Chart
        const revenueData = @json($revenueChartData);
        if (revenueData.length > 0) {
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                revenueChart = new Chart(revenueCtx, {
                    type: 'bar',
                    data: {
                        labels: revenueData.map(d => d.date),
                        datasets: [{
                            label: '{{ translate_inc("revenue") }}',
                            data: revenueData.map(d => d.revenue),
                            backgroundColor: 'rgba(34, 197, 94, 0.6)',
                            borderColor: 'rgb(34, 197, 94)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#9ca3af' } },
                            x: { grid: { color: 'rgba(255, 255, 255, 0.1)' }, ticks: { color: '#9ca3af' } }
                        }
                    }
                });
            }
        }

        // Visitors Chart
        const visitorsData = @json($visitorsChartData);
        if (visitorsData.length > 0) {
            const visitorsCtx = document.getElementById('visitorsChart');
            if (visitorsCtx) {
                visitorsChart = new Chart(visitorsCtx, {
                    type: 'line',
                    data: {
                        labels: visitorsData.map(d => d.date),
                        datasets: [
                            {
                                label: '{{ translate_inc("total_visitors") }}',
                                data: visitorsData.map(d => d.count),
                                borderColor: 'rgb(6, 182, 212)',
                                backgroundColor: 'rgba(6, 182, 212, 0.1)',
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: '{{ translate_inc("unique_visitors") }}',
                                data: visitorsData.map(d => d.unique_count),
                                borderColor: 'rgb(236, 72, 153)',
                                backgroundColor: 'rgba(236, 72, 153, 0.1)',
                                tension: 0.4,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { 
                                display: true,
                                position: 'top',
                                labels: {
                                    color: '#9ca3af',
                                    font: { size: 12 }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }, 
                                ticks: { color: '#9ca3af' } 
                            },
                            x: { 
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }, 
                                ticks: { color: '#9ca3af' } 
                            }
                        }
                    }
                });
            }
        }
    }

    // Listen for Livewire events
    document.addEventListener('livewire:navigated', function() {
        initializeCharts();
    });

    // Listen for custom charts-ready event
    Livewire.on('charts-ready', function() {
        // Small delay to ensure DOM is updated
        setTimeout(initializeCharts, 100);
    });

    // Initialize on first load
    document.addEventListener('DOMContentLoaded', initializeCharts);
</script>
@endpush
</div>