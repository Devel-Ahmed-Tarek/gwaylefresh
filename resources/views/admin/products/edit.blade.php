@extends('admin.layouts.main')

@section('title', isset($product) ? 'تعديل المنتج' : 'إضافة منتج جديد')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">{{ isset($product) ? 'تعديل المنتج' : 'إضافة منتج جديد' }}</h5>
                        </div>
                        <div class="card-body">
                            <form
                                action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @if (isset($product))
                                    @method('PUT')
                                @endif

                                <!-- Category -->
                                <div class="mb-3">
                                    <label class="form-label">التصنيف</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">اختر التصنيف</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name_ar }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Names -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالعربي</label>
                                        <input type="text" name="name_ar" class="form-control"
                                            value="{{ old('name_ar', $product->name_ar ?? '') }}">
                                        @error('name_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالإنجليزي</label>
                                        <input type="text" name="name_en" class="form-control"
                                            value="{{ old('name_en', $product->name_en ?? '') }}">
                                        @error('name_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Descriptions -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالعربي</label>
                                        <textarea name="description_ar" class="form-control" rows="3">{{ old('description_ar', $product->description_ar ?? '') }}</textarea>
                                        @error('description_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالإنجليزي</label>
                                        <textarea name="description_en" class="form-control" rows="3">{{ old('description_en', $product->description_en ?? '') }}</textarea>
                                        @error('description_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Price & Stock -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">السعر</label>
                                        <input type="number" name="price" class="form-control" step="0.01"
                                            value="{{ old('price', $product->price ?? '') }}">
                                        @error('price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">السعر المخفض</label>
                                        <input type="number" name="sale_price" class="form-control" step="0.01"
                                            value="{{ old('sale_price', $product->sale_price ?? '') }}">
                                        @error('sale_price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">المخزون</label>
                                        <input type="number" name="stock_quantity" class="form-control"
                                            value="{{ old('stock_quantity', $product->stock_quantity ?? '') }}">
                                        @error('stock_quantity')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Unit & Weight -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوحدة</label>
                                        <input type="text" name="unit" class="form-control"
                                            value="{{ old('unit', $product->unit ?? '') }}">
                                        @error('unit')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">وزن الوحدة</label>
                                        <input type="number" name="weight_per_unit" class="form-control" step="0.01"
                                            value="{{ old('weight_per_unit', $product->weight_per_unit ?? '') }}">
                                        @error('weight_per_unit')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Origin -->
                                <div class="mb-3">
                                    <label class="form-label">المصدر</label>
                                    <input type="text" name="origin" class="form-control"
                                        value="{{ old('origin', $product->origin ?? '') }}">
                                    @error('origin')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Image -->
                                <div class="mb-3">
                                    <label class="form-label">الصورة الرئيسية</label>
                                    <input type="file" name="image" class="form-control">
                                    @if (isset($product) && $product->image)
                                        <img src="{{ asset($product->image) }}" class="mt-2 rounded"
                                            style="width:120px;height:80px;object-fit:cover;">
                                    @endif
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Gallery -->
                                <div class="mb-3">
                                    <label class="form-label">معرض الصور</label>
                                    <input type="file" name="gallery[]" class="form-control" multiple>
                                    @if (isset($product) && $product->gallery)
                                        <div class="mt-2 d-flex flex-wrap">
                                            @foreach ($product->gallery as $img)
                                                <img src="{{ asset($img) }}" class="rounded me-1 mb-1"
                                                    style="width:80px;height:60px;object-fit:cover;">
                                            @endforeach
                                        </div>
                                    @endif
                                    @error('gallery')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Nutritional Info -->
                                <div class="mb-3">
                                    <label class="form-label">المعلومات الغذائية</label>
                                    <div id="nutritional-info-container">
                                        @php
                                            $nutritionalInfo = old(
                                                'nutritional_info',
                                                $product->nutritional_info ?? [],
                                            );
                                        @endphp
                                        @foreach ($nutritionalInfo as $info)
                                            <div class="input-group mb-2">
                                                <input type="text" name="nutritional_info[]" class="form-control"
                                                    value="{{ $info }}">
                                                <button class="btn btn-danger remove-nutritional"
                                                    type="button">حذف</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary" id="add-nutritional">إضافة معلومات
                                        غذائية</button>
                                    @error('nutritional_info')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Checkboxes -->
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                        {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label">نشط</label>
                                </div>
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">مميز</label>
                                </div>
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_organic" value="1"
                                        {{ old('is_organic', $product->is_organic ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label">عضوي</label>
                                </div>

                                <button type="submit"
                                    class="btn btn-success">{{ isset($product) ? 'تحديث' : 'حفظ' }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@section('scripts')
    <script>
        document.getElementById('add-nutritional').addEventListener('click', function() {
            let container = document.getElementById('nutritional-info-container');
            let div = document.createElement('div');
            div.classList.add('input-group', 'mb-2');
            div.innerHTML = `<input type="text" name="nutritional_info[]" class="form-control">
                     <button class="btn btn-danger remove-nutritional" type="button">حذف</button>`;
            container.appendChild(div);
        });

        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-nutritional')) {
                e.target.parentElement.remove();
            }
        });
    </script>
@endsection
