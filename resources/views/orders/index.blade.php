@extends('layouts.app')
@section('title', 'سجل الطلبات والعمليات')
@section('content')

<div class="flex flex-col gap-6 lg:gap-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h2 class="text-2xl lg:text-3xl font-black italic text-midnight-950 tracking-tighter">Luxury Order Pipeline</h2>
        <div class="flex gap-2 lg:gap-4 w-full sm:w-auto">
            <button class="flex-1 sm:flex-none glass-card px-4 lg:px-8 py-4 lg:py-5 font-black text-gray-700 hover:bg-white text-xs lg:text-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-invoice text-gold-600"></i>
                كشف عام
            </button>
            <a href="{{ route('orders.create') }}" class="flex-[2] sm:flex-none luxury-sidebar text-white px-6 lg:px-10 py-4 lg:py-5 rounded-2xl lg:rounded-3xl shadow-xl gold-glow font-black flex items-center justify-center gap-2 text-xs lg:text-sm">
                <i class="fa-solid fa-cart-plus text-gold-500"></i>
                طلب جديد
            </a>
        </div>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right min-w-[800px] lg:min-w-full">
                <thead>
                    <tr class="bg-midnight-950/5 text-midnight-950/40 text-[10px] lg:text-xs uppercase tracking-[0.2em] font-black border-b border-gray-100">
                        <th class="py-5 lg:py-6 px-6 lg:px-10">رقم الطلب</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">العميل</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">التاريخ</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">المبلغ</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">الحالة</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10 text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                    <tr class="group hover:bg-midnight-950/[0.02] transition-all duration-300">
                        <td class="py-6 lg:py-8 px-6 lg:px-10 font-black text-gold-600 text-sm lg:text-base">#{{ $order->order_number }}</td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <p class="font-black text-midnight-950 text-base lg:text-lg">{{ $order->customer->full_name }}</p>
                            <p class="text-[9px] text-gray-400 font-bold tracking-widest uppercase">Elite Member</p>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10 text-gray-500 font-bold text-[10px] lg:text-xs">
                            {{ $order->order_date }}
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <p class="font-black text-base lg:text-xl text-midnight-950">{{ number_format($order->total_amount, 2) }} ﷼</p>
                            <p class="text-[9px] lg:text-[10px] text-green-600 font-black uppercase">Paid: {{ number_format($order->paid_amount, 2) }}</p>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            @php
                                $statusColors = [
                                    'جاهز' => 'bg-green-50 text-green-700 border-green-200',
                                    'خياطة' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'قص' => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'تم التسليم' => 'bg-gray-50 text-gray-700 border-gray-200',
                                ];
                                $color = $statusColors[$order->status] ?? 'bg-white text-gray-600 border-gray-100';
                            @endphp
                            <span class="inline-flex items-center gap-2 px-3 lg:px-5 py-1.5 lg:py-2 {{ $color }} rounded-xl lg:rounded-2xl text-[9px] lg:text-[10px] font-black uppercase tracking-widest border">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10 text-center">
                            <button class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-midnight-950 text-white shadow-xl gold-glow flex items-center justify-center mx-auto hover:scale-110 transition-all">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-40 text-center font-bold text-gray-400 italic">سجل الطلبات فارغ حالياً</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
