@extends('admin.layouts.main')

@section('title', 'تفاصيل الفئة - جوايل فرش')
@section('page-title', 'تفاصيل الفئة')

@section('content')
    <div class="space-y-6">
        <!-- Category Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-center space-x-4 space-x-reverse">
                    @if ($category->image)
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name_ar }}"
                            class="h-16 w-16 rounded-lg object-cover">
                    @else
                        <div class="h-16 w-16 rounded-lg bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-xl"></i>
                        </div>
                    @endif

                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $category->name_ar }}</h1>
                        <p class="text-gray-600">{{ $category->name_en }}</p>
                    </div>
                </div>

                <div class="flex space-x-2 space-x-reverse">
                    <a href="{{ route('admin.categories.edit', $category) }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-edit ml-2"></i>
                        تعديل
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-arrow-right ml-2"></i>
                        العودة
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">الوصف (عربي)</h3>
                    <p class="text-gray-700">{{ $category->description_ar ?: 'لا يوجد وصف' }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">الوصف (إنجليزي)</h3>
                    <p class="text-gray-700">{{ $category->description_en ?: 'لا يوجد وصف' }}</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900">ترتيب العرض</h4>
                    <p class="text-2xl font-bold text-green-600">{{ $category->sort_order }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900">عدد المنتجات</h4>
                    <p class="text-2xl font-bold text-blue-600">{{ $category->products->count() }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-medium text-gray-900">الحالة</h4>
                    <span
                        class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                    {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $category->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Products in this category -->
        @if ($category->products->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">المنتجات في هذه الفئة</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الصورة</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    اسم المنتج</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    السعر</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    المخزون</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الحالة</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($category->products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($product->image)
                                            <img class="h-10 w-10 rounded-lg object-cover"
                                                src="{{ asset($product->image) }}" alt="{{ $product->name_ar }}">
                                        @else
                                            <div class="h-10 w-10 rounded-lg bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name_ar }}</div>
                                        <div class="text-sm text-gray-500">{{ $product->name_en }}</div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($product->current_price, 2) }} ج.م
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($product->stock_quantity) }} {{ $product->unit }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                            class="text-blue-600 hover:text-blue-900">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <i class="fas fa-box text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">لا توجد منتجات في هذه الفئة</h3>
                <p class="text-gray-500">لم يتم إضافة أي منتجات لهذه الفئة بعد.</p>
            </div>
        @endif
    </div>
@endsection
