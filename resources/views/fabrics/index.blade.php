@extends('layouts.app')
@section('title', 'مخزون الأقمشة الفاخرة')
@section('content')

<div class="flex flex-col gap-8 lg:gap-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 lg:gap-0">
        <h2 class="text-2xl lg:text-3xl font-black italic text-midnight-950 tracking-tighter">Luxury Fabrics Palette</h2>
        <a href="{{ route('fabrics.create') }}" class="w-full sm:w-auto luxury-sidebar text-white px-8 lg:px-10 py-4 lg:py-5 rounded-2xl lg:rounded-3xl shadow-xl gold-glow font-black flex items-center justify-center gap-3 transition hover:scale-[1.02]">
            <i class="fa-solid fa-plus-circle text-gold-500"></i>
            توريد قماش جديد
        </a>
    </div>

    <!-- Responsive Grid: 1 col on mobile, 3 on desktop -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-10">
        @forelse($fabrics as $fabric)
        <div class="glass-card p-6 lg:p-10 flex flex-col gap-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gold-600/5 rounded-bl-[100px] -mr-8 -mt-8 group-hover:bg-gold-600/10 transition-all"></div>
            
            <div class="flex justify-between items-start z-10">
                <div class="w-14 h-14 lg:w-16 lg:h-16 rounded-2xl bg-midnight-950 text-gold-500 flex items-center justify-center text-2xl lg:text-3xl gold-glow transition-transform group-hover:scale-105">
                    <i class="fa-solid fa-scroll"></i>
                </div>
                <div class="text-right">
                    <p class="text-[9px] lg:text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em] mb-1">Stock Level</p>
                    <p class="text-xl lg:text-2xl font-black {{ $fabric->stock_quantity <= $fabric->reorder_level ? 'text-red-500' : 'text-green-600' }}">
                        {{ $fabric->stock_quantity }} م
                    </p>
                </div>
            </div>

            <div class="z-10">
                <h3 class="text-xl lg:text-2xl font-black text-midnight-950 mb-2 truncate">{{ $fabric->fabric_name }}</h3>
                <p class="text-xs lg:text-sm text-gray-500 font-bold flex items-center gap-2">
                    <span class="w-3 h-3 lg:w-4 lg:h-4 rounded-full border border-gray-100 shadow-sm" style="background-color: {{ $fabric->color ?? '#eee' }}"></span>
                    {{ $fabric->color ?? 'غير محدد' }}
                </p>
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-50 z-10">
                <div>
                    <p class="text-[9px] lg:text-[10px] text-gray-400 font-black uppercase mb-1 tracking-wider">Metres Price</p>
                    <p class="text-lg lg:text-xl font-black text-gold-600">{{ number_format($fabric->price_per_meter, 2) }} ﷼</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('fabrics.edit', $fabric) }}" class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-midnight-950/5 text-midnight-950 hover:bg-gold-600 hover:text-white transition-all flex items-center justify-center">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </a>
                    <form action="{{ route('fabrics.destroy', $fabric) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا القماش؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-midnight-950/5 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-40 glass-card text-center font-bold text-gray-400 italic">
            لا توجد أقمشة مسجلة في المخزون
        </div>
        @endforelse
    </div>
</div>

@endsection
