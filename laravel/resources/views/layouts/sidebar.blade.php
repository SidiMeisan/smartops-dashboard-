<div x-show="sidebarOpen"
     class="fixed inset-0 z-40 bg-gray-900/80 lg:hidden"
     @click="sidebarOpen = false"
     x-transition.opacity>
</div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="absolute z-50 flex flex-col w-64 h-screen px-4 py-6 transition-transform duration-300 ease-in-out bg-gray-900 border-r border-gray-800 lg:static lg:translate-x-0">

    <div class="flex items-center justify-center pb-6 mb-6 border-b border-gray-800">
        <span class="text-xl font-bold tracking-wider text-gray-100 uppercase">OPS_PANEL</span>
    </div>

    <nav class="flex flex-col flex-1 space-y-1">

        <a href="{{ route('dashboard') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium transition-colors rounded-md
                  {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Dashboard
        </a>

        <a href="{{ route('inventory.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium transition-colors rounded-md
                  {{ request()->routeIs('inventory.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            Inventory
        </a>

        <a href="{{ route('devices.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium transition-colors rounded-md
                  {{ request()->routeIs('devices.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
            Devices
        </a>

        <a href="{{ route('activity.index') }}"
           class="flex items-center px-4 py-2.5 text-sm font-medium transition-colors rounded-md
                  {{ request()->routeIs('activity.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Activity Logs
        </a>

        <a href="{{ route('alerts.index') }}"
           class="flex items-center justify-between px-4 py-2.5 text-sm font-medium transition-colors rounded-md
                  {{ request()->routeIs('alerts.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100' }}">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Alerts
            </div>
            <span class="px-2 py-0.5 text-xs font-semibold text-white bg-red-600 rounded-full">3</span>
        </a>
    </nav>
</aside>
