@extends('layouts.app')
@section('title', 'إدارة العملاء')
@section('content')

<div class="flex flex-col gap-6 lg:gap-10">
    <!-- Header Area: Responsive Flex -->
    <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4 lg:gap-8 mb-2">
        <div class="flex-1 relative">
            <i class="fa-solid fa-magnifying-glass absolute right-5 top-1/2 transform -translate-y-1/2 text-gray-300"></i>
            <input type="text" placeholder="البحث برقم الجوال أو الاسم..." 
                   class="w-full glass-card border-none bg-white/40 focus:bg-white/80 focus:ring-2 focus:ring-gold-600/30 rounded-2xl lg:rounded-3xl pr-14 pl-6 py-4 lg:py-5 text-base lg:text-lg transition-all gold-glow outline-none">
        </div>
        <div class="flex flex-row items-center gap-3">
            <button class="glass-card px-4 lg:px-8 py-4 lg:py-5 flex items-center justify-center gap-2 font-black text-gray-700 hover:bg-white transition-all rounded-2xl lg:rounded-3xl flex-1 lg:flex-none text-sm lg:text-base">
                <i class="fa-solid fa-sliders text-gold-600"></i>
                <span class="hidden sm:inline">تخصيص</span>
            </button>
            <a href="{{ route('customers.create') }}" class="luxury-sidebar text-white px-6 lg:px-12 py-4 lg:py-5 rounded-2xl lg:rounded-3xl shadow-xl gold-glow hover:scale-[1.02] transition-all flex items-center justify-center gap-3 font-black flex-[2] lg:flex-none text-sm lg:text-base">
                <i class="fa-solid fa-user-plus text-gold-500"></i>
                إضافة عميل
            </a>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right min-w-[800px] lg:min-w-full">
                <thead>
                    <tr class="bg-midnight-950/5 text-midnight-950/40 text-[10px] lg:text-xs uppercase tracking-[0.2em] font-black border-b border-gray-100">
                        <th class="py-5 lg:py-6 px-6 lg:px-10">العميل</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">بيانات التواصل</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">إحصائيات</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10">الحالة</th>
                        <th class="py-5 lg:py-6 px-6 lg:px-10 text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $customer)
                    <tr class="group hover:bg-midnight-950/[0.02] transition-all duration-300">
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <div class="flex items-center gap-4 lg:gap-6">
                                <div class="w-10 h-10 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl bg-midnight-950 text-white flex items-center justify-center font-black text-lg lg:text-xl gold-glow group-hover:scale-105 transition-all">
                                    {{ mb_substr($customer->full_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-black text-base lg:text-xl text-midnight-950">{{ $customer->full_name }}</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Premium Client</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <p class="font-black text-sm lg:text-lg text-midnight-950" dir="ltr">{{ $customer->phone }}</p>
                            <p class="text-[10px] text-gray-400 font-bold italic">{{ $customer->email ?? 'pos@tailor.shop' }}</p>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-midnight-950/5 rounded-xl border border-gray-100">
                                <i class="fa-solid fa-tag text-gold-600 text-[10px]"></i>
                                <span class="font-black text-[10px] lg:text-xs text-midnight-950">5 معاملات</span>
                            </div>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-[9px] lg:text-[10px] font-black uppercase tracking-widest border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                نشط
                            </span>
                        </td>
                        <td class="py-6 lg:py-8 px-6 lg:px-10">
                            <div class="flex items-center justify-center gap-2 lg:gap-3 opacity-100 lg:opacity-0 group-hover:opacity-100 transition-all transform lg:translate-x-4 lg:group-hover:translate-x-0">
                                <a href="{{ route('customers.show', $customer) }}" class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-white border border-gray-100 text-midnight-950 hover:bg-midnight-950 hover:text-white transition-all shadow-sm flex items-center justify-center">
                                    <i class="fa-solid fa-eye text-sm lg:text-base"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-white border border-gray-100 text-midnight-950 hover:bg-gold-600 hover:text-white transition-all shadow-sm flex items-center justify-center">
                                    <i class="fa-solid fa-pen text-sm lg:text-base"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا العميل؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl lg:rounded-2xl bg-white border border-gray-100 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm flex items-center justify-center">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-40 text-center font-bold text-gray-400 italic">لا يوجد عملاء حالياً</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 lg:px-10 py-6 lg:py-8 bg-midnight-950/5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest text-center">Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}</p>
            <div class="flex gap-2">
                {{ $customers->links('pagination::simple-tailwind') }}
            </div>
        </div>
    </div>
</div>

@endsection
