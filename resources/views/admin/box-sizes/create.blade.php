@extends('admin.layouts.main')

@section('title', 'إضافة حجم صندوق جديد')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">إضافة حجم صندوق جديد</h4>
                        <a href="{{ route('admin.box-sizes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة
                        </a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.box-sizes.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Basic Information -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">المعلومات الأساسية</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">الصندوق <span
                                                            class="text-danger">*</span></label>
                                                    <select name="box_id"
                                                        class="form-select @error('box_id') is-invalid @enderror" required>
                                                        <option value="">اختر الصندوق</option>
                                                        @foreach ($boxes as $box)
                                                            <option value="{{ $box->id }}"
                                                                {{ old('box_id') == $box->id ? 'selected' : '' }}>
                                                                {{ $box->name_ar }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('box_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">كود الحجم <span
                                                            class="text-danger">*</span></label>
                                                    <select name="size_code"
                                                        class="form-select @error('size_code') is-invalid @enderror"
                                                        required>
                                                        <option value="">اختر كود الحجم</option>
                                                        <option value="small"
                                                            {{ old('size_code') == 'small' ? 'selected' : '' }}>صغير (small)
                                                        </option>
                                                        <option value="medium"
                                                            {{ old('size_code') == 'medium' ? 'selected' : '' }}>متوسط
                                                            (medium)</option>
                                                        <option value="large"
                                                            {{ old('size_code') == 'large' ? 'selected' : '' }}>كبير (large)
                                                        </option>
                                                        <option value="extra_large"
                                                            {{ old('size_code') == 'extra_large' ? 'selected' : '' }}>كبير
                                                            جداً (extra_large)</option>
                                                    </select>
                                                    @error('size_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">اسم الحجم بالعربية <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="size_name"
                                                        class="form-control @error('size_name') is-invalid @enderror"
                                                        value="{{ old('size_name') }}" required>
                                                    @error('size_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">ترتيب العرض</label>
                                                    <input type="number" name="sort_order"
                                                        class="form-control @error('sort_order') is-invalid @enderror"
                                                        value="{{ old('sort_order', 1) }}" min="1">
                                                    @error('sort_order')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pricing Information -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">معلومات التسعير</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">السعر الأساسي <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" name="price"
                                                        class="form-control @error('price') is-invalid @enderror"
                                                        value="{{ old('price') }}" step="0.01" min="0" required>
                                                    @error('price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">السعر المخفض</label>
                                                    <input type="number" name="sale_price"
                                                        class="form-control @error('sale_price') is-invalid @enderror"
                                                        value="{{ old('sale_price') }}" step="0.01" min="0">
                                                    @error('sale_price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Weight Information -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">معلومات الوزن</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">مضاعف الوزن <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" name="weight_multiplier"
                                                        class="form-control @error('weight_multiplier') is-invalid @enderror"
                                                        value="{{ old('weight_multiplier', 1.0) }}" step="0.1"
                                                        min="0.1" required>
                                                    <small class="form-text text-muted">مثال: 0.5 للصغير، 1.0 للمتوسط، 1.5
                                                        للكبير، 2.0 للكبير جداً</small>
                                                    @error('weight_multiplier')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">الوزن المتوقع (كيلو)</label>
                                                    <input type="number" name="total_weight"
                                                        class="form-control @error('total_weight') is-invalid @enderror"
                                                        value="{{ old('total_weight') }}" step="0.1" min="0">
                                                    <small class="form-text text-muted">اتركه فارغاً ليتم حسابه
                                                        تلقائياً</small>
                                                    @error('total_weight')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">وحدة الوزن</label>
                                                    <select name="weight_unit"
                                                        class="form-select @error('weight_unit') is-invalid @enderror">
                                                        <option value="kg"
                                                            {{ old('weight_unit', 'kg') == 'kg' ? 'selected' : '' }}>
                                                            كيلوغرام (kg)</option>
                                                        <option value="g"
                                                            {{ old('weight_unit') == 'g' ? 'selected' : '' }}>غرام (g)
                                                        </option>
                                                        <option value="lb"
                                                            {{ old('weight_unit') == 'lb' ? 'selected' : '' }}>رطل (lb)
                                                        </option>
                                                    </select>
                                                    @error('weight_unit')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Status and Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">الحالة والإعدادات</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">الحالة</label>
                                                <select name="is_active"
                                                    class="form-select @error('is_active') is-invalid @enderror">
                                                    <option value="1"
                                                        {{ old('is_active', 1) == 1 ? 'selected' : '' }}>نشط</option>
                                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>
                                                        غير نشط</option>
                                                </select>
                                                @error('is_active')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">مميز</label>
                                                <select name="is_featured"
                                                    class="form-select @error('is_featured') is-invalid @enderror">
                                                    <option value="0"
                                                        {{ old('is_featured', 0) == 0 ? 'selected' : '' }}>عادي</option>
                                                    <option value="1"
                                                        {{ old('is_featured') == 1 ? 'selected' : '' }}>مميز</option>
                                                </select>
                                                @error('is_featured')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Descriptions -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">الوصف</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">الوصف بالعربية</label>
                                                <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" rows="3">{{ old('description_ar') }}</textarea>
                                                @error('description_ar')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">الوصف بالإنجليزية</label>
                                                <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" rows="3">{{ old('description_en') }}</textarea>
                                                @error('description_en')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.box-sizes.index') }}"
                                            class="btn btn-secondary">إلغاء</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> حفظ الحجم
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto-fill size name when size code changes
        document.querySelector('select[name="size_code"]').addEventListener('change', function() {
            const sizeCode = this.value;
            const sizeNameInput = document.querySelector('input[name="size_name"]');
            const weightMultiplierInput = document.querySelector('input[name="weight_multiplier"]');

            const sizeNames = {
                'small': 'صغير',
                'medium': 'متوسط',
                'large': 'كبير',
                'extra_large': 'كبير جداً'
            };

            const weightMultipliers = {
                'small': 0.5,
                'medium': 1.0,
                'large': 1.5,
                'extra_large': 2.0
            };

            if (sizeCode && sizeNames[sizeCode]) {
                sizeNameInput.value = sizeNames[sizeCode];
                weightMultiplierInput.value = weightMultipliers[sizeCode];
            }
        });
    </script>
@endpush

<h5 class="card-title mb-0">الوصف</h5>
</div>
<div class="card-body">
    <div class="mb-3">
        <label class="form-label">الوصف بالعربية</label>
        <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" rows="3">{{ old('description_ar') }}</textarea>
        @error('description_ar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">الوصف بالإنجليزية</label>
        <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" rows="3">{{ old('description_en') }}</textarea>
        @error('description_en')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
</div>
</div>
</div>

<!-- Submit Button -->
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.box-sizes.index') }}" class="btn btn-secondary">إلغاء</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> حفظ الحجم
            </button>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-fill size name when size code changes
    document.querySelector('select[name="size_code"]').addEventListener('change', function() {
        const sizeCode = this.value;
        const sizeNameInput = document.querySelector('input[name="size_name"]');
        const weightMultiplierInput = document.querySelector('input[name="weight_multiplier"]');

        const sizeNames = {
            'small': 'صغير',
            'medium': 'متوسط',
            'large': 'كبير',
            'extra_large': 'كبير جداً'
        };

        const weightMultipliers = {
            'small': 0.5,
            'medium': 1.0,
            'large': 1.5,
            'extra_large': 2.0
        };

        if (sizeCode && sizeNames[sizeCode]) {
            sizeNameInput.value = sizeNames[sizeCode];
            weightMultiplierInput.value = weightMultipliers[sizeCode];
        }
    });
</script>
@endpush
