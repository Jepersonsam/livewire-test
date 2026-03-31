<nav class="bg-white shadow mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-xl font-bold text-blue-600">Livewire-task</span>
                </div>
                <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                    <a href="/" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->is('/') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                        User
                    </a>
                    <a href="/customers" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->is('customers') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                        Customer
                    </a>
                    <a href="/city-orders" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->is('city-orders') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                        Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
