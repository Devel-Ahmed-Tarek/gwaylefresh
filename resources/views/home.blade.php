<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وجهتك الأولى لشراء الفواكه والخضروات الطازجة</title>
    <meta name="description" content="متجر إلكتروني متخصص في بيع الفواكه والخضروات الطازجة مع توصيل سريع ومجاني">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'cairo': ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        'primary': '#22c55e',
                        'secondary': '#f97316',
                        'accent': '#84cc16',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        .hero-bg {
            background: linear-gradient(135deg, #22c55e 0%, #84cc16 100%);
        }

        .product-card {
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .category-item {
            transition: all 0.3s ease;
        }

        .category-item:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-gray-50 font-cairo">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <!-- Top Bar -->
        <div class="bg-primary text-white py-2">
            <div class="container mx-auto px-4 flex justify-between items-center text-sm">
                <div class="flex items-center space-x-4 space-x-reverse">
                    <span><i class="fas fa-phone ml-1"></i> تواصل معنا: 010054354</span>
                </div>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <span>سجل معنا الآن واحصل على عروض وخصومات تصل حتى 125%</span>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3 space-x-reverse">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                        <i class="fas fa-leaf text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">جوايل فرش</span>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl mx-8">
                    <div class="relative">
                        <input type="text" placeholder="ابحث عن العناصر"
                            class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <button class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="hidden lg:flex items-center space-x-6 space-x-reverse">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary font-medium">الرئيسية</a>
                    <a href="{{ route('products.index') }}"
                        class="text-gray-700 hover:text-primary font-medium">الفواكه</a>
                    <a href="{{ route('products.index') }}"
                        class="text-gray-700 hover:text-primary font-medium">الخضروات</a>
                    <a href="#" class="text-gray-700 hover:text-primary font-medium">تخفيضات</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary font-medium">نبذة عنا</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary font-medium">تواصل معنا</a>
                </nav>

                <!-- User Actions -->
                <div class="flex items-center space-x-4 space-x-reverse">
                    <button class="p-2 text-gray-700 hover:text-primary">
                        <i class="fas fa-user text-xl"></i>
                    </button>
                    <button class="p-2 text-gray-700 hover:text-primary">
                        <i class="fas fa-heart text-xl"></i>
                    </button>
                    <button class="p-2 text-gray-700 hover:text-primary relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span
                            class="absolute -top-1 -right-1 bg-secondary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-bg py-20">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                        وجهتك الأولى لشراء الفواكه والخضروات الطازجة
                    </h1>
                    <p class="text-xl mb-8 opacity-90">
                        منتجات طازجة مختارة بعناية، توصيل سريع ومجاني، جودة 100% مضمونة
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button
                            class="bg-secondary hover:bg-orange-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-colors">
                            ابدأ التسوق
                        </button>
                        <button
                            class="bg-white hover:bg-gray-100 text-primary px-8 py-4 rounded-lg font-semibold text-lg transition-colors">
                            انضم إلينا
                        </button>
                    </div>

                    <!-- Customer Reviews -->
                    <div class="mt-12 flex items-center space-x-6 space-x-reverse">
                        <div class="flex items-center space-x-2 space-x-reverse">
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="text-lg font-semibold">4.9</span>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold">أكثر من 9K+ العملاء السعداء</div>
                            <div class="text-sm opacity-80">أكثر من 19K منتج متنوع</div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="فواكه وخضروات طازجة" class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-orange-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-undo text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">لك حقية إسترجاع التالف</h3>
                    <p class="text-gray-600">نضمن لك حق إرجاع أي منتج تالف أو غير مطابق للمواصفات مع ضمان استرداد أو
                        استبدال فوري</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-green-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">جودة 100%</h3>
                    <p class="text-gray-600">نضمن لك منتجات طازجة مختارة بعناية فائقة مع أعلى معايير الجودة والطعم
                        الطبيعي الصحي</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-accent-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-truck text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">توصيل مجاني</h3>
                    <p class="text-gray-600">نوفر لك منتجات طازجة مختارة مع خدمة توصيل سريعة ومجانية مع ضمان إرجاع
                        المنتج في حالة التلف</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-3xl font-bold text-gray-800">فئات شائعة</h2>
                <a href="{{ route('products.index') }}"
                    class="text-primary hover:text-green-600 font-medium flex items-center">
                    عرض جميع الفئات
                    <i class="fas fa-arrow-left mr-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-6">
                @forelse($categories as $category)
                    <div class="category-item bg-white p-6 rounded-xl text-center shadow-sm hover:shadow-md">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            @if ($category->icon)
                                <i class="{{ $category->icon }} text-2xl text-primary"></i>
                            @else
                                <i class="fas fa-apple-alt text-2xl text-primary"></i>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-800 text-sm">{{ $category->name_ar }}</h3>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">لا توجد فئات متاحة حالياً</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-3xl font-bold text-gray-800">المنتجات المميزة</h2>
                <a href="{{ route('products.index') }}"
                    class="text-primary hover:text-green-600 font-medium flex items-center">
                    عرض جميع المنتجات
                    <i class="fas fa-arrow-left mr-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @forelse($featuredProducts as $product)
                    <div class="product-card bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="relative">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name_ar }}"
                                class="w-full h-48 object-cover">
                            @if ($product->is_on_sale)
                                <div
                                    class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                                    -{{ $product->discount_percentage }}%
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 mb-2">{{ $product->name_ar }}</h3>
                            <div class="flex items-center mb-2">
                                <div class="flex text-yellow-400 text-sm">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-sm text-gray-500 mr-2">({{ $product->review_count }})</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    @if ($product->is_on_sale)
                                        <span
                                            class="text-lg font-bold text-primary">{{ number_format($product->sale_price, 2) }}
                                            جنيه</span>
                                        <span
                                            class="text-sm text-gray-500 line-through">{{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span
                                            class="text-lg font-bold text-primary">{{ number_format($product->price, 2) }}
                                            جنيه</span>
                                    @endif
                                </div>
                                <button
                                    class="bg-primary hover:bg-green-600 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                    إضافة
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500">لا توجد منتجات متاحة حالياً</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Boxes -->
    @if ($featuredBoxes->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between mb-12">
                    <h2 class="text-3xl font-bold text-gray-800">بوكسات مميزة</h2>
                    <a href="{{ route('boxes.index') }}"
                        class="text-primary hover:text-green-600 font-medium flex items-center">
                        عرض جميع البوكسات
                        <i class="fas fa-arrow-left mr-2"></i>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach ($featuredBoxes as $box)
                        <div class="product-card bg-white rounded-xl shadow-sm overflow-hidden">
                            <div class="relative">
                                <img src="{{ $box->image_url }}" alt="{{ $box->name_ar }}"
                                    class="w-full h-48 object-cover">
                                @if ($box->is_on_sale)
                                    <div
                                        class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                                        -{{ $box->discount_percentage }}%
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $box->name_ar }}</h3>
                                <p class="text-gray-600 mb-4">{{ Str::limit($box->description_ar, 100) }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2 space-x-reverse">
                                        @if ($box->is_on_sale)
                                            <span
                                                class="text-2xl font-bold text-primary">{{ number_format($box->sale_price, 2) }}
                                                جنيه</span>
                                            <span
                                                class="text-sm text-gray-500 line-through">{{ number_format($box->price, 2) }}</span>
                                        @else
                                            <span
                                                class="text-2xl font-bold text-primary">{{ number_format($box->price, 2) }}
                                                جنيه</span>
                                        @endif
                                    </div>
                                    <button
                                        class="bg-primary hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                        إضافة
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Special Offer -->
    <section class="py-16 bg-gradient-to-r from-green-400 to-green-600">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h2 class="text-4xl font-bold mb-6">عرض التوفير</h2>
                    <p class="text-xl mb-8 opacity-90">
                        عرض خاص على الخوخ والتفاح الطازج! جودة ممتازة بطعم لذيذ وسعر يوفر لك أكثر...
                    </p>
                    <div class="flex items-center space-x-4 space-x-reverse mb-8">
                        <div class="bg-white bg-opacity-20 rounded-full w-16 h-16 flex items-center justify-center">
                            <span class="text-2xl font-bold">20</span>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full w-16 h-16 flex items-center justify-center">
                            <span class="text-2xl font-bold">55</span>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full w-16 h-16 flex items-center justify-center">
                            <span class="text-2xl font-bold">60</span>
                        </div>
                    </div>
                    <button
                        class="bg-white hover:bg-gray-100 text-primary px-8 py-4 rounded-lg font-semibold text-lg transition-colors">
                        تسوق الآن
                    </button>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1566385101042-1a0aa0c1268c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="عرض خاص" class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4">حول المتجر</h3>
                    <p class="text-gray-300 mb-4">
                        نحن متجر متخصص في توفير أفضل أنواع الفواكه والخضروات الطازجة مع ضمان الجودة والطعم الأصلي.
                    </p>
                    <div class="flex items-center space-x-2 space-x-reverse text-sm text-gray-300">
                        <i class="fas fa-phone"></i>
                        <span>010054354</span>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-xl font-bold mb-4">روابط سريعة</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">الرئيسية</a></li>
                        <li><a href="{{ route('products.index') }}"
                                class="text-gray-300 hover:text-white">المنتجات</a></li>
                        <li><a href="{{ route('boxes.index') }}" class="text-gray-300 hover:text-white">البوكسات</a>
                        </li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white">نبذة عنا</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white">تواصل معنا</a>
                        </li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-xl font-bold mb-4">الفئات</h3>
                    <ul class="space-y-2">
                        @foreach ($categories->take(5) as $category)
                            <li><a href="{{ route('products.category', $category) }}"
                                    class="text-gray-300 hover:text-white">{{ $category->name_ar }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-xl font-bold mb-4">تابعنا</h3>
                    <div class="flex space-x-4 space-x-reverse">
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2025 جوايل فرش - جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Simple cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add to cart buttons
            const addToCartButtons = document.querySelectorAll('button[class*="bg-primary"]');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Simple cart animation
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    this.classList.remove('bg-primary');
                    this.classList.add('bg-green-600');

                    setTimeout(() => {
                        this.innerHTML = 'إضافة';
                        this.classList.remove('bg-green-600');
                        this.classList.add('bg-primary');
                    }, 2000);
                });
            });
        });
    </script>
</body>

</html>
