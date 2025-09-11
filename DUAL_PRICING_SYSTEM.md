# نظام التسعير المزدوج للمنتجات

## المفهوم الأساسي

تم إضافة نظام تسعير مزدوج للمنتجات ليدعم سعرين مختلفين:

### 1. السعر العادي للمنتج

-   **المكان**: جدول `products`
-   **الاستخدام**: عندما يطلب العميل المنتج منفرداً
-   **الحقول**: `price`, `sale_price`

### 2. السعر الخاص داخل البوكس

-   **المكان**: جدول `box_items`
-   **الاستخدام**: عندما يكون المنتج جزء من البوكس
-   **الحقول**: `box_price`, `box_sale_price`

## كيفية عمل النظام

### مثال عملي:

**منتج: تفاح**

-   السعر العادي: 50 ج.م
-   السعر داخل البوكس: 35 ج.م (خصم 30%)

**عندما يطلب العميل:**

-   **تفاح منفرد**: يدفع 50 ج.م
-   **تفاح داخل بوكس**: يدفع 35 ج.م

## الحقول الجديدة في BoxItem

```sql
box_price       DECIMAL(10,2) NULL  -- سعر المنتج داخل البوكس
box_sale_price  DECIMAL(10,2) NULL  -- سعر التخفيض داخل البوكس
```

## الدوال الجديدة في BoxItem Model

### 1. `getCurrentBoxPriceAttribute()`

```php
// يعطي السعر الحالي للمنتج داخل البوكس
$item->current_box_price; // box_sale_price ?? box_price ?? product->current_price
```

### 2. `getTotalBoxPriceAttribute()`

```php
// يعطي السعر الإجمالي للمنتج داخل البوكس
$item->total_box_price; // quantity * current_box_price
```

### 3. `getHasBoxPriceAttribute()`

```php
// يتحقق من وجود سعر خاص للبوكس
$item->has_box_price; // box_price !== null
```

### 4. `getIsOnSaleInBoxAttribute()`

```php
// يتحقق من وجود خصم داخل البوكس
$item->is_on_sale_in_box; // box_sale_price < box_price
```

### 5. `getBoxDiscountPercentageAttribute()`

```php
// يعطي نسبة الخصم داخل البوكس
$item->box_discount_percentage; // نسبة الخصم
```

## الدوال الجديدة في BoxItemService

### 1. `calculateBoxItemsTotalPrice($boxId)`

```php
// يحسب السعر الإجمالي لجميع منتجات البوكس
$totalPrice = $boxItemService->calculateBoxItemsTotalPrice($boxId);
```

### 2. `calculateBoxItemsTotalPriceBySize($boxId, $sizeCode)`

```php
// يحسب السعر الإجمالي حسب حجم البوكس
$totalPrice = $boxItemService->calculateBoxItemsTotalPriceBySize($boxId, 'large');
```

## مثال على الاستخدام

```php
// إضافة منتج للبوكس بسعر خاص
$boxItem = $boxItemService->addProductToBox(
    $boxId = 1,
    $productId = 5,
    $quantity = 2,
    $isRequired = true,
    $weight = 1.5,
    $weightUnit = 'kg',
    $baseWeight = 0.5,
    $weightPerUnit = 0.2,
    $boxPrice = 35.00,        // سعر خاص داخل البوكس
    $boxSalePrice = 30.00     // سعر التخفيض داخل البوكس
);

// حساب السعر الإجمالي
$totalPrice = $boxItem->total_box_price; // 2 * 30 = 60 ج.م
```

## المميزات

1. **مرونة في التسعير**: كل منتج يمكن أن يكون له سعر مختلف داخل البوكس
2. **خصومات خاصة**: يمكن تطبيق خصومات إضافية داخل البوكس
3. **حساب تلقائي**: النظام يحسب السعر الإجمالي تلقائياً
4. **توافق مع النظام القديم**: إذا لم يتم تحديد سعر البوكس، يستخدم السعر العادي

## الخطوات التالية

1. **تشغيل Migration**: `php artisan migrate`
2. **تحديث Views**: لإضافة حقول السعر في النماذج
3. **اختبار النظام**: للتأكد من عمل الحسابات بشكل صحيح
4. **تحديث API**: لدعم السعرين في الطلبات

## الفوائد التجارية

-   **زيادة المبيعات**: البوكسات تصبح أكثر جاذبية بأسعار مخفضة
-   **مرونة التسعير**: يمكن تعديل أسعار البوكسات دون تأثير على المنتجات المنفردة
-   **تحليل أفضل**: يمكن تتبع أداء المنتجات في البوكسات مقابل المنتجات المنفردة
