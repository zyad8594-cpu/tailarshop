@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')

<!-- Stat Cards: Responsive Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 mb-12">
    <!-- Stat Card 1 -->
    <div class="glass-card p-6 lg:p-8 flex flex-col gap-4">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 font-bold text-[10px] uppercase tracking-widest mb-1">الطلبات النشطة</p>
                <h3 class="text-3xl lg:text-4xl font-black text-midnight-950">{{ $stats['active_orders'] }}</h3>
            </div>
            <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl bg-gold-600/10 flex items-center justify-center text-gold-600 gold-glow">
                <i class="fa-solid fa-spinner text-xl lg:text-2xl"></i>
            </div>
        </div>
        <p class="text-xs lg:text-sm text-green-600 font-bold flex items-center gap-1">
            <i class="fa-solid fa-arrow-trend-up"></i> +12% هذا الشهر
        </p>
    </div>

    <!-- Stat Card 2 (Luxury Dark) -->
    <div class="glass-card p-6 lg:p-8 flex flex-col gap-4 text-white luxury-sidebar gold-glow">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 font-bold text-[10px] uppercase tracking-widest mb-1">الإيرادات</p>
                <h3 class="text-3xl lg:text-4xl font-black text-gold-500">{{ $stats['revenue'] }}</h3>
            </div>
            <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl bg-gold-500 flex items-center justify-center text-midnight-950 gold-glow">
                <i class="fa-solid fa-crown text-xl lg:text-2xl"></i>
            </div>
        </div>
        <p class="text-xs lg:text-sm text-gold-500/80 font-bold">مستوى أداء ممتاز</p>
    </div>

    <!-- Stat Card 3 -->
    <div class="glass-card p-6 lg:p-8 flex flex-col gap-4">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 font-bold text-[10px] uppercase tracking-widest mb-1">العملاء</p>
                <h3 class="text-3xl lg:text-4xl font-black text-midnight-950">{{ $stats['customers'] }}</h3>
            </div>
            <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl bg-midnight-950/5 flex items-center justify-center text-midnight-950">
                <i class="fa-solid fa-user-tie text-xl lg:text-2xl"></i>
            </div>
        </div>
        <p class="text-xs lg:text-sm text-gray-400 font-bold uppercase tracking-widest">Client Portfolio</p>
    </div>

    <!-- Stat Card 4 -->
    <div class="glass-card p-6 lg:p-8 flex flex-col gap-4">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 font-bold text-[10px] uppercase tracking-widest mb-1">نقص المخزون</p>
                <h3 class="text-3xl lg:text-4xl font-black text-midnight-950">{{ $stats['low_stock'] }}</h3>
            </div>
            <div class="w-12 h-12 lg:w-14 lg:h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-600">
                <i class="fa-solid fa-triangle-exclamation text-xl lg:text-2xl"></i>
            </div>
        </div>
        <p class="text-xs lg:text-sm text-red-600 font-bold">تنبيه مخزون منخفض</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-10">
    <!-- Recent Orders Table -->
    <div class="lg:col-span-2 glass-card p-6 lg:p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-xl lg:text-2xl font-black text-midnight-950 italic">أحدث المعاملات</h2>
            <a href="{{ route('orders.index') }}" class="text-gold-600 font-black hover:underline text-xs lg:text-sm uppercase tracking-tighter">View All</a>
        </div>
        
        <div class="space-y-4 lg:space-y-6">
            @forelse($recentOrders as $order)
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 lg:p-6 border border-gray-50 rounded-2xl lg:rounded-3xl hover:bg-white/50 transition gap-4">
                <div class="flex items-center gap-4 lg:gap-6">
                    <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-midnight-950 text-white flex items-center justify-center font-black">
                        {{ $loop->iteration }}
                    </div>
                    <div>
                        <p class="font-black text-base lg:text-lg">{{ $order->customer->full_name }}</p>
                        <p class="text-[9px] lg:text-[10px] text-gray-400 uppercase font-bold tracking-widest mt-0.5">Order {{ $order->order_number }}</p>
                    </div>
                </div>
                <div class="text-right w-full sm:w-auto flex sm:flex-col justify-between sm:justify-start items-center sm:items-end">
                    <p class="font-black text-gold-600 text-base lg:text-lg">{{ number_format($order->total_amount, 2) }} ﷼</p>
                    <p class="text-[10px] text-gray-400 font-bold bg-gray-50 px-2 py-0.5 rounded-lg">{{ $order->status }}</p>
                </div>
            </div>
            @empty
            <div class="text-center py-20 text-gray-400 font-bold italic">
                لا توجد طلبات حديثة حالياً
            </div>
            @endforelse
        </div>
    </div>
    
    <!-- Quick Actions Panel -->
    <div class="glass-card p-6 lg:p-10 flex flex-col gap-6 lg:gap-8 luxury-sidebar text-white shadow-2xl gold-glow">
        <h2 class="text-xl lg:text-2xl font-black italic">إجراءات سريعة</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
            <a href="{{ route('orders.create') }}" class="w-full flex items-center justify-center lg:justify-start gap-4 p-4 lg:p-5 rounded-xl lg:rounded-2xl bg-gold-600 text-white gold-glow font-black hover:scale-[1.02] transition">
                <i class="fa-solid fa-plus-circle text-xl lg:text-2xl"></i>
                <span class="text-sm lg:text-base">طلب جديد</span>
            </a>
            <a href="{{ route('customers.create') }}" class="w-full flex items-center justify-center lg:justify-start gap-4 p-4 lg:p-5 rounded-xl lg:rounded-2xl bg-white/5 text-white font-black hover:bg-white/10 transition border border-white/10">
                <i class="fa-solid fa-user-plus text-xl lg:text-2xl text-gold-500"></i>
                <span class="text-sm lg:text-base">تسجيل عميل</span>
            </a>
            <a href="{{ route('fabrics.create') }}" class="w-full flex items-center justify-center lg:justify-start gap-4 p-4 lg:p-5 rounded-xl lg:rounded-2xl bg-white/5 text-white font-black hover:bg-white/10 transition border border-white/10">
                <i class="fa-solid fa-scroll text-xl lg:text-2xl text-gold-500"></i>
                <span class="text-sm lg:text-base">توريد أقمشة</span>
            </a>
        </div>

        <div class="mt-auto pt-6 lg:pt-10 border-t border-white/10 hidden lg:block">
            <p class="text-[10px] text-gray-500 font-bold uppercase mb-4 tracking-widest">حالة النظام</p>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <p class="text-[10px] font-bold text-gray-300 italic">كل الأنظمة تعمل بكفاءة عالية</p>
            </div>
        </div>
    </div>
</div>

@endsection
