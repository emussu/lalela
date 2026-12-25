<header class="fixed md:static top-0 left-0 right-0 z-30
               flex h-16 md:h-20 items-center justify-between
               px-4 md:px-8 bg-white dark:bg-slate-900
               border-b border-primary/5 shadow-sm">

    <!-- LEFT: MENU -->
    <div class="flex items-center gap-4">

        <button @click="sidebarOpen = !sidebarOpen"
                class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition">
            <span class="material-symbols-outlined text-[26px] text-purple-700">
                menu
            </span>
        </button>

        <div class="hidden md:flex items-center gap-2 font-extrabold text-lg">
            <span class="text-yellow-500">Dashboard</span>
        </div>

    </div>

    @php
        $user = auth()->user();

        $enterprise = $user?->enterprise_id
            ? \App\Models\Enterprises::with(['subscriptions.plan'])
                ->find($user->enterprise_id)
            : null;

        $used = 0;
        $limit = 0;
        $remaining = null;

        $activeSubscription = null;
        $isFreeTrial = false;

        if ($enterprise) {

            $subscriptions = $enterprise->subscriptions()
                ->with('plan')
                ->where('status', 'active')
                ->get();

            $used = $subscriptions->sum('used_recipients');

            $limit = $subscriptions->sum(function ($sub) {
                return $sub->plan->recipient_limit ?? 0;
            });

            $remaining = $limit > 0 ? max(0, $limit - $used) : null;

            $activeSubscription = $subscriptions->sortByDesc('id')->first();

            $isFreeTrial = $activeSubscription?->plan?->name === 'Free Trial';
        }
    @endphp

    <!-- RIGHT -->
    <div class="flex items-center gap-4">

        @if($enterprise)

            <!-- USAGE CARD -->
            <div class="hidden md:flex items-center gap-4 bg-gray-50 dark:bg-slate-800 px-4 py-2 rounded-xl">

                <!-- TOTAL -->
                <div class="text-center">
                    <div class="text-[10px] uppercase text-gray-500">Total</div>
                    <div class="font-bold text-purple-700">
                        {{ $limit > 0 ? $limit : '8' }}
                    </div>
                </div>

                <!-- USED -->
                <div class="text-center">
                    <div class="text-[10px] uppercase text-gray-500">Used</div>
                    <div class="font-bold text-gray-800 dark:text-white">
                        {{ $used }}
                    </div>
                </div>

                <!-- REMAINING -->
                <div class="text-center">
                    <div class="text-[10px] uppercase text-gray-500">Left</div>
                    <div class="font-bold text-green-600">
                        {{ $limit > 0 ? $remaining : '8' }}
                    </div>
                </div>

                <!-- PROGRESS -->
                @if($limit > 0)
                    <div class="w-28">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-2 bg-gradient-to-r from-purple-700 to-yellow-500 rounded-full"
                                 style="width: {{ min(100, ($used / $limit) * 100) }}%">
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            <!-- CTA BUTTONS -->
            @if(!$activeSubscription)

                <a href="{{ route('billings.plans') }}"
                   class="px-4 py-2 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition">
                    Subscribe
                </a>

            @elseif($isFreeTrial)

                <a href="{{ route('billings.plans') }}"
                   class="px-4 py-2 rounded-xl bg-yellow-500 text-purple-900 text-sm font-bold hover:bg-yellow-600 transition">
                    Upgrade
                </a>

            @else

                <a href="{{ route('billings.plans') }}"
                   class="px-4 py-2 rounded-xl bg-purple-700 text-white text-sm font-bold hover:bg-purple-800 transition">
                    Manage Plan
                </a>

            @endif

        @else

            <a href="{{ route('billings.plans') }}"
               class="px-4 py-2 rounded-xl bg-green-600 text-white text-sm font-bold hover:bg-green-700 transition">
                Get Started
            </a>

        @endif

    </div>

</header>