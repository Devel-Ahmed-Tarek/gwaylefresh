# نظام البيع والمبيعات

## المفهوم الأساسي

تم إنشاء نظام شامل لإدارة المبيعات والطلبات يدعم:

### 1. أنواع الطلبات

-   **منتجات فردية**: طلب منتجات منفردة
-   **بوكس**: طلب بوكسات بأحجام مختلفة
-   **اشتراك**: طلبات متكررة

### 2. أنواع التوصيل

-   **توصيل فوري**: توصيل فوري
-   **توصيل مجدول**: توصيل في تاريخ ووقت محدد

### 3. حالات الطلب

-   **في الانتظار**: طلب جديد
-   **مؤكد**: تم تأكيد الطلب
-   **قيد التحضير**: جاري تحضير الطلب
-   **في الطريق**: تم إرسال الطلب للتوصيل
-   **تم التسليم**: تم تسليم الطلب
-   **ملغي**: تم إلغاء الطلب

## المكونات الأساسية

### 1. Order Model

```php
// الحقول الأساسية
order_number      // رقم الطلب الفريد
user_id          // العميل
order_type       // نوع الطلب
delivery_type    // نوع التوصيل
delivery_zone_id // منطقة التوصيل
status           // حالة الطلب
subtotal         // المجموع الفرعي
delivery_fee     // رسوم التوصيل
discount_amount  // مبلغ الخصم
total_amount     // المجموع الإجمالي
customer_name    // اسم العميل
customer_phone   // رقم الهاتف
delivery_address // عنوان التوصيل
```

### 2. OrderItem Model

```php
// الحقول الأساسية
order_id        // رقم الطلب
product_id      // المنتج (إذا كان منتج فردي)
box_id          // البوكس (إذا كان بوكس)
item_name       // اسم العنصر وقت الطلب
quantity        // الكمية
unit            // الوحدة
unit_price      // سعر الوحدة
total_price     // السعر الإجمالي
product_snapshot // نسخة من بيانات المنتج وقت الطلب
```

### 3. OrderService

```php
// الدوال الأساسية
createOrder($orderData)           // إنشاء طلب جديد
createOrderItem($orderId, $itemData) // إنشاء عنصر طلب
calculateOrderTotals($items, $deliveryZoneId) // حساب المجاميع
updateOrderStatus($orderId, $status) // تحديث حالة الطلب
getOrderStatistics($filters)      // إحصائيات الطلبات
```

## كيفية عمل النظام

### 1. إنشاء طلب جديد

#### مثال على إنشاء طلب منتجات فردية:

```php
$orderData = [
    'user_id' => 1,
    'order_type' => 'individual',
    'delivery_type' => 'instant',
    'delivery_zone_id' => 1,
    'customer_name' => 'أحمد محمد',
    'customer_phone' => '01234567890',
    'delivery_address' => 'شارع التحرير، القاهرة',
    'items' => [
        [
            'type' => 'product',
            'product_id' => 1,
            'quantity' => 2.5
        ],
        [
            'type' => 'product',
            'product_id' => 2,
            'quantity' => 1.0
        ]
    ]
];

$order = $orderService->createOrder($orderData);
```

#### مثال على إنشاء طلب بوكس:

```php
$orderData = [
    'user_id' => 1,
    'order_type' => 'box',
    'delivery_type' => 'scheduled',
    'delivery_date' => '2025-09-15',
    'delivery_time' => '14:00',
    'delivery_zone_id' => 2,
    'customer_name' => 'فاطمة علي',
    'customer_phone' => '01234567891',
    'delivery_address' => 'شارع النيل، الجيزة',
    'items' => [
        [
            'type' => 'box',
            'box_id' => 1,
            'size_code' => 'large',
            'quantity' => 1
        ]
    ]
];

$order = $orderService->createOrder($orderData);
```

### 2. حساب المجاميع

النظام يحسب تلقائياً:

-   **المجموع الفرعي**: مجموع أسعار المنتجات/البوكسات
-   **رسوم التوصيل**: حسب منطقة التوصيل
-   **الخصم**: أي خصومات مطبقة
-   **المجموع الإجمالي**: المجموع النهائي

### 3. تحديث حالة الطلب

```php
// تحديث حالة الطلب
$order = $orderService->updateOrderStatus($orderId, 'confirmed');

// التحقق من إمكانية التحديث
if ($order->can_be_modified) {
    // يمكن تعديل الطلب
}

if ($order->can_be_cancelled) {
    // يمكن إلغاء الطلب
}
```

## المميزات

### 1. **نظام تسعير ذكي**

-   استخدام الأسعار الخاصة داخل البوكسات
-   حساب رسوم التوصيل تلقائياً
-   دعم الخصومات

### 2. **إدارة شاملة للطلبات**

-   تتبع حالة الطلب
-   تحديث الحالة بسهولة
-   طباعة الطلبات

### 3. **دعم أنواع متعددة**

-   منتجات فردية
-   بوكسات بأحجام مختلفة
-   اشتراكات

### 4. **نظام توصيل مرن**

-   توصيل فوري
-   توصيل مجدول
-   مناطق توصيل مختلفة

### 5. **إحصائيات مفصلة**

-   إجمالي الطلبات
-   إجمالي الإيرادات
-   متوسط قيمة الطلب
-   توزيع الطلبات حسب الحالة والنوع

## الواجهات

### 1. **صفحة إنشاء طلب جديد**

-   اختيار العميل
-   إضافة المنتجات/البوكسات
-   تحديد معلومات التوصيل
-   حساب المجاميع تلقائياً

### 2. **صفحة عرض الطلبات**

-   قائمة بجميع الطلبات
-   فلاتر متقدمة
-   تحديث حالة الطلب
-   طباعة الطلبات

### 3. **صفحة تفاصيل الطلب**

-   عرض جميع تفاصيل الطلب
-   عناصر الطلب
-   ملخص المبالغ
-   تحديث حالة الطلب

## API Endpoints

### 1. **إنشاء طلب جديد**

```
POST /admin/orders
```

### 2. **عرض الطلبات**

```
GET /admin/orders
```

### 3. **عرض تفاصيل طلب**

```
GET /admin/orders/{order}
```

### 4. **تحديث حالة الطلب**

```
POST /admin/orders/{order}/update-status
```

### 5. **حساب المجاميع (AJAX)**

```
POST /admin/api/calculate-totals
```

### 6. **تفاصيل المنتج (AJAX)**

```
GET /admin/api/products/{product}
```

### 7. **تفاصيل البوكس (AJAX)**

```
GET /admin/api/boxes/{box}
```

## مثال على الاستخدام

### إنشاء طلب بوكس فواكه كبير:

```php
$orderData = [
    'user_id' => 1,
    'order_type' => 'box',
    'delivery_type' => 'instant',
    'delivery_zone_id' => 1,
    'customer_name' => 'محمد أحمد',
    'customer_phone' => '01234567890',
    'delivery_address' => 'شارع التحرير، القاهرة',
    'items' => [
        [
            'type' => 'box',
            'box_id' => 1, // بوكس الفواكه
            'size_code' => 'large', // حجم كبير
            'quantity' => 1
        ]
    ]
];

$order = $orderService->createOrder($orderData);
// النتيجة: طلب بقيمة 75 ج.م (سعر البوكس الكبير)
```

### إنشاء طلب منتجات فردية:

```php
$orderData = [
    'user_id' => 2,
    'order_type' => 'individual',
    'delivery_type' => 'scheduled',
    'delivery_date' => '2025-09-15',
    'delivery_time' => '16:00',
    'delivery_zone_id' => 2,
    'customer_name' => 'فاطمة علي',
    'customer_phone' => '01234567891',
    'delivery_address' => 'شارع النيل، الجيزة',
    'items' => [
        [
            'type' => 'product',
            'product_id' => 1, // تفاح أحمر
            'quantity' => 2.0
        ],
        [
            'type' => 'product',
            'product_id' => 2, // موز
            'quantity' => 1.5
        ]
    ]
];

$order = $orderService->createOrder($orderData);
// النتيجة: طلب بقيمة 50 ج.م (20×2 + 12×1.5) + رسوم التوصيل
```

## الفوائد التجارية

-   **زيادة المبيعات**: نظام سهل لإضافة الطلبات
-   **تتبع دقيق**: متابعة حالة كل طلب
-   **إدارة فعالة**: تحديث الحالات بسهولة
-   **تقارير مفصلة**: إحصائيات شاملة للمبيعات
-   **مرونة في التسعير**: دعم الأسعار الخاصة للبوكسات
