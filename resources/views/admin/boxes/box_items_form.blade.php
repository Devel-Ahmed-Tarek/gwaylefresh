@extends('admin.layouts.main')

@section('title', isset($boxItem) ? 'تعديل عنصر البوكس' : 'إضافة عنصر للبوكس')

@section('content')
    <section class="pc-container">
        <div class="pc-content">

            <div class="page-header">
                <h2>{{ isset($boxItem) ? 'تعديل عنصر البوكس' : 'إضافة عنصر للبوكس' }}: {{ $box->name_ar }}</h2>
            </div>

            <form
                action="{{ isset($boxItem) ? route('admin.boxes.items.update', [$box, $boxItem]) : route('admin.boxes.items.store', $box) }}"
                method="POST">
                @csrf
                @if (isset($boxItem))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="product_id">المنتج</label>
                    <select name="product_id" id="product_id" class="form-control" required>
                        <option value="">اختر المنتج</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @if (isset($boxItem) && $boxItem->product_id == $product->id) selected @endif>
                                {{ $product->name_ar }} ({{ $product->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="quantity">الكمية</label>
                    <input type="number" name="quantity" id="quantity" class="form-control"
                        value="{{ old('quantity', $boxItem->quantity ?? 1) }}" min="0" step="0.01" required>
                    @error('quantity')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="weight">الوزن (كجم)</label>
                    <input type="number" name="weight" id="weight" class="form-control"
                        value="{{ old('weight', $boxItem->weight ?? 0) }}" min="0" step="0.01" required>
                    @error('weight')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price_before_discount">السعر قبل الخصم</label>
                    <input type="number" name="price_before_discount" id="price_before_discount" class="form-control"
                        value="{{ old('price_before_discount', $boxItem->price_before_discount ?? 0) }}" min="0"
                        step="0.01" required>
                    @error('price_before_discount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price_after_discount">السعر بعد الخصم</label>
                    <input type="number" name="price_after_discount" id="price_after_discount" class="form-control"
                        value="{{ old('price_after_discount', $boxItem->price_after_discount ?? 0) }}" min="0"
                        step="0.01" required>
                    @error('price_after_discount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_required">إلزامي</label>
                    <select name="is_required" id="is_required" class="form-control">
                        <option value="1" @if (isset($boxItem) && $boxItem->is_required) selected @endif>نعم</option>
                        <option value="0" @if (isset($boxItem) && !$boxItem->is_required) selected @endif>لا</option>
                    </select>
                    @error('is_required')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="sort_order">ترتيب الظهور</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control"
                        value="{{ old('sort_order', $boxItem->sort_order ?? 0) }}" min="0">
                    @error('sort_order')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($boxItem) ? 'تحديث' : 'إضافة' }}</button>
                <a href="{{ route('admin.boxes.show', $box) }}" class="btn btn-secondary">العودة للبوكس</a>
            </form>

        </div>
    </section>
@endsection
