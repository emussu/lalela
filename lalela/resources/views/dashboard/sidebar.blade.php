<aside
    class="fixed inset-y-0 left-0 z-50 w-72 max-w-full bg-primary text-white shadow-xl
           transform transition-transform duration-300 ease-in-out
           -translate-x-full md:translate-x-0 flex flex-col
           overflow-hidden"
    :class="{ 'translate-x-0': sidebarOpen }">

    <!-- Scrollable content -->
    <div class="flex-1 flex flex-col overflow-y-auto sidebar-scroll">

         <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-8 flex-shrink-0">
            <div class="flex size-15 items-center justify-center rounded-xl bg-accent-orange shadow-lg">
                <span class="material-symbols-outlined text-2xl">campaign</span>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white">Lalela Survey</h1>
                <p class="text-[15px] titlecase tracking-widest text-white/80">
                    Listen at Scale, Act with Intelligence
                </p>
            </div>
        </div>
     @php $user = Auth::user(); $permissions = $user->user_group->permissions; @endphp <!-- Navigation --> 
     <nav class="px-4 space-y-1"> {{-- HOME SECTION --}} @if($permissions->contains('name', 'Home section')) <p class="px-4 pt-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/40"> Home </p> @endif {{-- DASHBOARD --}} 
        @if($permissions->contains('name', 'Dashboard')) <a href="{{ route('dashboard') }}" class="flex h-11 items-center gap-3 rounded-lg bg-accent-orange px-4 text-sm font-semibold shadow"> <span class="material-symbols-outlined">dashboard</span> Dashboard </a> 
        @endif {{-- SYSTEM SETTINGS HEADER --}} 

@if($permissions->contains('name', 'Categories section')) <hr class="my-4 border-white/10"> <p class="px-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/40"> Categories </p>
                <a href="{{ route('categories.index') }}"
                   class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">
                    <span class="material-symbols-outlined">sell</span>
                 Category
                </a>
            @endif

         @if($permissions->contains('name', 'enterprises section')) 
    <a href="{{ route('enterprises.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

        <span class="material-symbols-outlined">
            business
        </span>

        Enterprises
    </a>
@endif


@if($permissions->contains('name', 'Templates section')) 
    <a href="{{ route('templates.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

        <span class="material-symbols-outlined">
            checklist
        </span>

        Surveys
    </a>
@endif

@if($permissions->contains('name', 'Trigger section')) 
    <a href="{{ route('triggers.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

        <span class="material-symbols-outlined">data_table</span>

       Data Source
    </a>
@endif
@if($permissions->contains('name', 'Campaigns section')) 
    <a href="{{ route('campaigns.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

        <span class="material-symbols-outlined">campaign</span>

       Campaign
    </a>
@endif
@if($permissions->contains('name', 'Analytics section')) 
    <a href="{{ route('analytics.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">analytics</span>

       Analytics
    </a>
@endif

     @if($permissions->contains('name', 'plans section')) <hr class="my-4 border-white/10"> <p class="px-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/80"> Billings</p> @endif {{-- USER MANAGEMENT DROPDOWN --}}

@if($permissions->contains('name', 'subscription plans section')) 
    <a href="{{ route('subscription-plans.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">box_edit</span>

       Config Plans
    </a>
@endif

@if($permissions->contains('name', 'enterprise plans section')) 
    <a href="{{ route('enterprise_subscriptions.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">package</span>

       Enterprise Plans
    </a>
@endif

@if($permissions->contains('name', 'transactions section')) 
    <a href="{{ route('enterprise_transactions.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">activity_zone</span>

       Enterprise Transactions
    </a>
@endif

@if($permissions->contains('name', 'billings section')) 
    <a href="{{ route('billings.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">receipt</span>

       Billing
    </a>
@endif

           
        @if($permissions->contains('name', 'systems settings section')) <hr class="my-4 border-white/10"> <p class="px-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/40"> Systems Settings </p> @endif {{-- USER MANAGEMENT DROPDOWN --}}

@if($permissions->contains('name', 'Communication Config')) 
    <a href="{{ route('config.index') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">settings</span>

       Configuration
    </a>
@endif
@if($permissions->contains('name', 'User Profile')) 
    <a href="{{ route('profile.edit') }}"
       class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition">

      <span class="material-symbols-outlined">group</span>

       User Profile
    </a>
@endif

         @if($permissions->contains('name', 'user management')) <div x-data="{ open: false }"> <button @click="open = !open" class="flex h-11 w-full items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition"> <span class="material-symbols-outlined">group</span> <span class="flex-1 text-left text-sm font-medium">User Management</span> <span class="material-symbols-outlined text-sm" :class="open ? 'rotate-90' : ''">chevron_right</span> </button> <div x-show="open" x-collapse class="ml-6 mt-1 space-y-1"> <a href="{{ route('settings.usergroup') }}" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> User Groups </a> <a href="{{ route('settings.user') }}" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> Add User </a> <a href="{{ route('settings.userlist') }}" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> User List </a> </div> </div> @endif {{-- UTILITIES DROPDOWN --}} 
         @if($permissions->contains('name', 'utilities')) <div x-data="{ open: false }" class="mt-1"> <button @click="open = !open" class="flex h-11 w-full items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition"> <span class="material-symbols-outlined">build</span> <span class="flex-1 text-left text-sm font-medium">Utilities</span> <span class="material-symbols-outlined text-sm" :class="open ? 'rotate-90' : ''">chevron_right</span> </button> <div x-show="open" x-collapse class="ml-6 mt-1 space-y-1"> <a href="#" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> Error 404 </a> <a href="#" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> Error 500 </a> <a href="#" class="flex h-9 items-center rounded-lg px-3 text-sm text-white/60 hover:bg-white/10 hover:text-white"> Maintenance </a> </div> </div> @endif {{-- SETTINGS --}} 
         @if($permissions->contains('name', 'settings')) <a href="{{ route('settings.Settings') }}" class="mt-2 flex h-11 items-center gap-3 rounded-lg px-4 text-white/70 hover:bg-white/10 hover:text-white transition"> <span class="material-symbols-outlined">settings</span> Settings </a> @endif </nav> </div>
    </div>

    <!-- Bottom User & Logout (Fixed) -->
    <div class="border-t border-white/10 p-4 flex-shrink-0">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
            <div class="size-10 rounded-full bg-accent-orange flex items-center justify-center">
                <span class="material-symbols-outlined">person</span>
            </div>

            <div class="flex-1 overflow-hidden">
                <p class="truncate text-sm font-bold">{{ $user->fname }} {{ $user->lname }}</p>
                <p class="truncate text-xs text-white/50">{{ Auth::user()->user_group->group_name }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-white/40 hover:text-white">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </form>
        </div>
    </div>

</aside> 
