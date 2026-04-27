@extends('layouts.app')
@section('title', 'توريد قماش جديد')
@section('content')

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-10">
        <a href="{{ route('fabrics.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-gray-100 flex items-center justify-center text-midnight-950 hover:bg-gold-600 hover:text-white transition-all shadow-sm">
            <i class="fa-solid fa-arrow-right"></i>
        </a>
        <h2 class="text-3xl font-black italic text-midnight-950">Supply Premium Fabric</h2>
    </div>

    <form action="{{ route('fabrics.store') }}" method="POST" class="glass-card p-10 lg:p-16 flex flex-col gap-10">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Fabric Name -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">اسم القماش</label>
                <div class="relative">
                    <i class="fa-solid fa-scroll absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="fabric_name" required placeholder="مثال: سميراميس ياباني" 
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Color -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">اللون / الدرجة</label>
                <div class="relative">
                    <i class="fa-solid fa-palette absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="color" placeholder="مثال: أبيض سكري" 
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Price Per Meter -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">سعر المتر</label>
                <div class="relative">
                    <i class="fa-solid fa-money-bill-wave absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="number" step="0.01" name="price_per_meter" required placeholder="0.00" dir="ltr"
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Initial Stock -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">الكمية المتوفرة (بالمتر)</label>
                <div class="relative">
                    <i class="fa-solid fa-ruler-horizontal absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="number" step="0.1" name="stock_quantity" required placeholder="0.0" dir="ltr"
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Reorder Level -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">حد التنبيه (أقل كمية)</label>
                <div class="relative">
                    <i class="fa-solid fa-bell-concierge absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="number" step="0.1" name="reorder_level" required value="5" dir="ltr"
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Supplier -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">المورد / المصنع</label>
                <div class="relative">
                    <i class="fa-solid fa-truck-ramp-box absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="supplier" placeholder="اسم المفتش أو المصدر" 
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end pt-6 border-t border-gray-50">
            <button type="submit" class="luxury-sidebar text-white px-16 py-5 rounded-3xl shadow-2xl gold-glow font-black hover:scale-105 transition-all flex items-center gap-4">
                <i class="fa-solid fa-box-open text-gold-500"></i>
                تسجيل في المخزون
            </button>
        </div>
    </form>
</div>

@endsection
