<nav class="space-y-4">
    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->is('dashboard') ? 'bg-gold-600 text-white shadow-lg gold-glow' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa-solid fa-chart-line text-lg"></i>
        <span class="font-bold">لوحة التحكم</span>
    </a>
    <a href="{{ route('customers.index') }}" wire:navigate class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->is('customers*') ? 'bg-gold-600 text-white shadow-lg gold-glow' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa-solid fa-users text-lg"></i>
        <span class="font-bold">إدارة العملاء</span>
    </a>
    <a href="{{ route('orders.index') }}" wire:navigate class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->is('orders*') ? 'bg-gold-600 text-white shadow-lg gold-glow' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa-solid fa-receipt text-lg"></i>
        <span class="font-bold">الطلبات</span>
    </a>
    <a href="{{ route('fabrics.index') }}" wire:navigate class="flex items-center gap-4 px-6 py-4 rounded-2xl transition-all duration-300 {{ request()->is('fabrics*') ? 'bg-gold-600 text-white shadow-lg gold-glow' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa-solid fa-rug text-lg"></i>
        <span class="font-bold">المخزون</span>
    </a>
</nav>
