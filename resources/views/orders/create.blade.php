@extends('layouts.app')
@section('title', 'تسجيل طلب جديد')
@section('content')

<div class="max-w-6xl mx-auto">
    <div class="flex items-center gap-4 mb-10">
        <a href="{{ route('orders.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-gray-100 flex items-center justify-center text-midnight-950 hover:bg-gold-600 hover:text-white transition-all shadow-sm">
            <i class="fa-solid fa-arrow-right"></i>
        </a>
        <h2 class="text-3xl font-black italic text-midnight-950">New Bespoke Order</h2>
    </div>

    <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        @csrf
        
        <!-- Selection Sidebar -->
        <div class="lg:col-span-2 flex flex-col gap-8">
            
            <!-- Step 1: Customer & Logistics -->
            <div class="glass-card p-10 flex flex-col gap-8">
                <h3 class="text-xl font-black italic border-b border-gray-100 pb-4">1. بيانات العميل والمواعيد</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col gap-3">
                        <label class="text-xs font-black uppercase tracking-widest text-gray-400">اختر العميل</label>
                        <select name="customer_id" required class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl px-6 py-4 font-bold text-midnight-950 outline-none">
                            <option value="">-- اختر من القائمة --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->customer_id }}">{{ $customer->full_name }} ({{ $customer->phone }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-3">
                        <label class="text-xs font-black uppercase tracking-widest text-gray-400">تاريخ الاستلام المتوقع</label>
                        <input type="date" name="delivery_date" required class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl px-6 py-4 font-bold text-midnight-950 outline-none">
                    </div>
                    
                    <input type="hidden" name="order_date" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <!-- Step 2: Garment & Fabric -->
            <div class="glass-card p-10 flex flex-col gap-8">
                <h3 class="text-xl font-black italic border-b border-gray-100 pb-4">2. نوع الثوب والقماش</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col gap-3">
                        <label class="text-xs font-black uppercase tracking-widest text-gray-400">نوع الثوب / اللباس</label>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($garmentTypes as $type)
                            <label class="cursor-pointer">
                                <input type="radio" name="garment_type_id" value="{{ $type->garment_type_id }}" class="peer hidden" required>
                                <div class="p-4 border-2 border-transparent bg-midnight-950/5 rounded-2xl peer-checked:border-gold-600 peer-checked:bg-gold-600/5 transition-all text-center">
                                    <p class="font-bold text-sm">{{ $type->type_name }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <label class="text-xs font-black uppercase tracking-widest text-gray-400">اختر القماش</label>
                        <select name="fabric_id" required class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-2xl px-6 py-4 font-bold text-midnight-950 outline-none">
                            @foreach($fabrics as $fabric)
                                <option value="{{ $fabric->fabric_id }}">{{ $fabric->fabric_name }} ({{ $fabric->stock_quantity }} م متبقي)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Step 3: Measurements (Interactive) -->
            <div class="glass-card p-10 flex flex-col gap-8">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                    <h3 class="text-xl font-black italic">3. سجل المقاسات الفنية</h3>
                    <span class="text-[10px] bg-gold-600/10 text-gold-600 px-3 py-1 rounded-full font-black uppercase tracking-widest">Precision Entry</span>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @php
                        $metrics = ['الطول', 'الكتف', 'الصدر', 'الرقبة', 'اليد', 'الوسع', 'الكبك', 'الأسفل'];
                    @endphp
                    @foreach($metrics as $metric)
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-black uppercase text-gray-400">{{ $metric }}</label>
                        <input type="number" step="0.25" placeholder="0.0" 
                               class="w-full bg-midnight-950/5 border-none focus:ring-2 focus:ring-gold-600/30 rounded-xl px-4 py-3 font-black text-center text-midnight-950 outline-none">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary & Checkout -->
        <div class="flex flex-col gap-8">
            <div class="glass-card p-10 luxury-sidebar text-white gold-glow flex flex-col gap-8 sticky top-10">
                <h3 class="text-2xl font-black italic">ملخص الفاتورة</h3>
                
                <div class="flex flex-col gap-6">
                    <div class="flex justify-between items-center text-gray-400 font-bold uppercase text-xs tracking-widest">
                        <span>قيمة الخياطة والقماش</span>
                        <input type="number" name="total_amount" id="total_amount" value="350" required class="bg-transparent border-none text-right font-black text-xl text-gold-500 w-24 outline-none">
                    </div>
                    <div class="h-px bg-white/10"></div>
                    <div class="flex justify-between items-center text-gray-400 font-bold uppercase text-xs tracking-widest">
                        <span>المبلغ المدفوع (عربون)</span>
                        <input type="number" name="paid_amount" id="paid_amount" value="100" required class="bg-transparent border-none text-right font-black text-xl text-white w-24 outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">حالة الطلب الأولية</label>
                    <select name="status" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 font-bold text-sm outline-none">
                        <option value="قص">مرحلة القص</option>
                        <option value="خياطة">مرحلة الخياطة</option>
                        <option value="جاهز">جاهز للتسليم</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-gold-600 text-midnight-950 py-5 rounded-2xl font-black text-lg gold-glow hover:scale-105 transition-all mt-4 flex items-center justify-center gap-3">
                    <i class="fa-solid fa-file-invoice text-xl"></i>
                    تأكيد الطلب والطباعة
                </button>
                
                <p class="text-[9px] text-center text-gray-500 font-bold italic">يتوجب أخذ المقاسات قبل أو بعد تسجيل الطلب مباشرة</p>
            </div>
        </div>
    </form>
</div>

@endsection
