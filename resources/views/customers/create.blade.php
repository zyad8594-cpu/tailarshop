@extends('layouts.app')
@section('title', 'إضافة عميل جديد')
@section('content')

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-10">
        <a href="{{ route('customers.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-gray-100 flex items-center justify-center text-midnight-950 hover:bg-gold-600 hover:text-white transition-all shadow-sm">
            <i class="fa-solid fa-arrow-right"></i>
        </a>
        <h2 class="text-3xl font-black italic text-midnight-950">New Client Registration</h2>
    </div>

    <form action="{{ route('customers.store') }}" method="POST" class="glass-card p-10 lg:p-16 flex flex-col gap-10">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Full Name -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">الاسم الكريم بالكامل</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="full_name" required placeholder="مثال: خالد محمد العلي" 
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Phone Number -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">رقم الهاتف الجوال</label>
                <div class="relative">
                    <i class="fa-solid fa-phone absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="phone" required placeholder="05xxxxxxxx" dir="ltr"
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Email (Optional) -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">البريد الإلكتروني (اختياري)</label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="email" name="email" placeholder="client@example.com" dir="ltr"
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>

            <!-- Address -->
            <div class="flex flex-col gap-3">
                <label class="text-xs font-black uppercase tracking-widest text-gray-400">المدينة / الحي</label>
                <div class="relative">
                    <i class="fa-solid fa-location-dot absolute right-6 top-1/2 -translate-y-1/2 text-gold-600"></i>
                    <input type="text" name="address" placeholder="الرياض، حي النخيل" 
                           class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl pr-14 pl-6 py-4 font-bold text-midnight-950 outline-none transition-all">
                </div>
            </div>
        </div>

        <!-- Notes -->
        <div class="flex flex-col gap-3">
            <label class="text-xs font-black uppercase tracking-widest text-gray-400">ملاحظات خاصة</label>
            <textarea name="notes" rows="4" placeholder="أي تفاصيل إضافية عن العميل أو تفضيلاته..." 
                      class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-3xl p-8 font-bold text-midnight-950 outline-none transition-all resize-none"></textarea>
        </div>

        <!-- Submit -->
        <div class="flex justify-end pt-6 border-t border-gray-50">
            <button type="submit" class="luxury-sidebar text-white px-16 py-5 rounded-3xl shadow-2xl gold-glow font-black hover:scale-105 transition-all flex items-center gap-4">
                <i class="fa-solid fa-check-circle text-gold-500"></i>
                حفظ بيانات العميل
            </button>
        </div>
    </form>
</div>

@endsection
