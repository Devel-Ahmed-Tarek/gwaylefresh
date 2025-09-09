<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وجهتك الأولى لشراء الفواكه والخضروات الطازجة</title>
    <meta name="description" content="متجر إلكتروني متخصص في بيع الفواكه والخضروات الطازجة مع توصيل سريع ومجاني">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
            <div class="promo-text">
                <span>سجل معنا الآن واحصل علي عروض وخصومات تصل حتي 25%</span>
            </div>
            <div class="contact-info">
                <span>تواصل معنا 010054254</span>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo-section">
                <div class="logo">
                    <span class="logo-text">Logoipsum</span>
                </div>
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="search-container">
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
                <input type="text" class="search-input" placeholder="ابحث عن العناصر">
                <button class="category-dropdown">
                    جمع الفئات <i class="fas fa-chevron-down"></i>
                </button>
            </div>

            <nav class="nav-links">
                <a href="#">الرئيسية</a>
                <a href="#">الفاكة</a>
                <a href="#">الخضروات</a>
                <a href="#">تخفيضات</a>
                <a href="#">نبذه عنا</a>
                <a href="#">تواصل معنا</a>
            </nav>

            <div class="user-actions">
                <button class="action-btn">
                    <i class="fas fa-user"></i>
                </button>
                <button class="action-btn">
                    <i class="fas fa-heart"></i>
                    <span class="cart-badge">0</span>
                </button>
                <button class="action-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">1</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-text">
                <h1>
                    <span class="hero-title-main">وجهتك الأولي لشراء</span>
                    <span class="hero-title-fruits">الفواحة</span>
                    <span class="hero-title-vegetables">و الخضروات الطازجة</span>
                </h1>
                <div class="hero-buttons">
                    <a href="#" class="btn-primary">ابدأ التسوق</a>
                    <a href="#" class="btn-secondary">انضم إلينا</a>
                </div>
                <div class="customer-reviews">
                    <div class="reviews-section">
                        <span class="review-text">تقيمات بعض العملاء</span>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="customer-avatars">
                            <div class="avatar"></div>
                            <div class="avatar"></div>
                            <div class="avatar"></div>
                            <div class="avatar"></div>
                            <div class="avatar"></div>
                        </div>
                    </div>
                    <div class="stats">
                        <span class="stat-item">أكثر من 9K+ العملاء السعداء</span>
                        <span class="stat-item">أكثر من 19K+ أنواع متنوعة</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="shopping-basket">
                    <div class="basket-handle"></div>
                    <div class="basket-content">
                        <div class="produce-item carrot"></div>
                        <div class="produce-item pepper"></div>
                        <div class="produce-item broccoli"></div>
                        <div class="produce-item tomato"></div>
                        <div class="produce-item zucchini"></div>
                        <div class="produce-item garlic"></div>
                        <div class="peppercorns"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h3>لك حقية إسترجاع التالف</h3>
                <p>نضمن لك استرجاع أي منتج تالف أو غير مطابق للمواصفات</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>جودة 100%</h3>
                <p>نقدم لك أفضل الفواكه والخضروات الطازجة من مصادر موثوقة</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>توصيل مجاني</h3>
                <p>توصيل مجاني لجميع الطلبات مع ضمان وصولها في أفضل حال</p>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="section-header">
            <h2 class="section-title">فئات شائعة</h2>
            <a href="#" class="view-all-link">عرض الكل <i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="categories-grid">
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-apple-alt"></i>
                </div>
                <div class="category-name">تفاح بلدي</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-pepper-hot"></i>
                </div>
                <div class="category-name">بصل أحمر</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-banana"></i>
                </div>
                <div class="category-name">موز</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="category-name">طماطم</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-peach"></i>
                </div>
                <div class="category-name">خوخ</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-pepper-hot"></i>
                </div>
                <div class="category-name">فلفل حار</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-potato"></i>
                </div>
                <div class="category-name">بطاطس</div>
            </div>
            <div class="category-item">
                <div class="category-icon">
                    <i class="fas fa-grapes"></i>
                </div>
                <div class="category-name">عنب أحمر</div>
            </div>
        </div>
    </section>

    <!-- Special Offer Section -->
    <section class="special-offer-section">
        <div class="offer-content">
            <div class="offer-text">
                <h2>عرض التوفير</h2>
                <p>عرض خاص على الخوخ والتفاح الطازج! جودة ممتازة بطعم لذيذ وسعر يوفر لك أكثر..</p>
                <div class="countdown-timer">
                    <div class="timer-item">20</div>
                    <div class="timer-item">55</div>
                    <div class="timer-item">60</div>
                </div>
                <a href="#" class="btn-primary">تسوق الآن</a>
            </div>
            <div class="offer-image">
                <img src="https://images.unsplash.com/photo-1566385101042-1a0aa0c1268c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                    alt="عرض خاص">
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="products-grid">
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1566385101042-1a0aa0c1268c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                        alt="برتقال">
                    <div class="discount-badge">-20%</div>
                </div>
                <div class="product-info">
                    <h3 class="product-name">برتقال</h3>
                    <div class="product-rating">
                        <div class="stars-small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(4)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">$11.10</span>
                        <span class="price-original">$13.90</span>
                    </div>
                    <button class="add-to-cart-btn">إضافة</button>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                        alt="طماطم">
                </div>
                <div class="product-info">
                    <h3 class="product-name">طماطم</h3>
                    <div class="product-rating">
                        <div class="stars-small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(10)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">$11.10</span>
                    </div>
                    <button class="add-to-cart-btn">إضافة</button>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                        alt="بطاطس">
                </div>
                <div class="product-info">
                    <h3 class="product-name">بطاطس</h3>
                    <div class="product-rating">
                        <div class="stars-small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(10)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">$11.10</span>
                    </div>
                    <button class="add-to-cart-btn">إضافة</button>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                        alt="موز">
                </div>
                <div class="product-info">
                    <h3 class="product-name">موز</h3>
                    <div class="product-rating">
                        <div class="stars-small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(10)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">$11.10</span>
                    </div>
                    <button class="add-to-cart-btn">إضافة</button>
                </div>
            </div>
            <div class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                        alt="بصل أحمر">
                </div>
                <div class="product-info">
                    <h3 class="product-name">بصل أحمر</h3>
                    <div class="product-rating">
                        <div class="stars-small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(10)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">$11.10</span>
                    </div>
                    <button class="add-to-cart-btn">إضافة</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="quote-icon">
                    <i class="fas fa-quote-right"></i>
                </div>
                <p class="testimonial-text">تجربة رائعة مع هذا المتجر، الاستجابة سريعة والاهتمام بالتفاصيل واضح</p>
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">ك</div>
                    <div class="author-info">
                        <h4>كريم محمود</h4>
                        <p>عميل</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="quote-icon">
                    <i class="fas fa-quote-right"></i>
                </div>
                <p class="testimonial-text">جودة ممتازة في التوصيل والتغليف، أنصح الجميع بالتعامل معهم</p>
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">إ</div>
                    <div class="author-info">
                        <h4>إسلام طلة</h4>
                        <p>عميل</p>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="quote-icon">
                    <i class="fas fa-quote-right"></i>
                </div>
                <p class="testimonial-text">خدمة عملاء ممتازة ومنتجات طازجة، سأستمر في التعامل معهم</p>
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <div class="testimonial-author">
                    <div class="author-avatar">أ</div>
                    <div class="author-info">
                        <h4>أحمد علي</h4>
                        <p>عميل</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Section -->
    <section class="app-section">
        <div class="app-content">
            <div class="app-text">
                <h2>تسوق أسرع مع تطبيق جوايل فرش</h2>
                <div class="coming-soon">قريباً</div>
                <p>تطبيق موبايل متكامل لسهولة التسوق والطلب في أي وقت ومن أي مكان</p>
                <div class="download-buttons">
                    <a href="#" class="download-btn">
                        <i class="fab fa-apple"></i>
                        Download on the App Store
                    </a>
                    <a href="#" class="download-btn">
                        <i class="fab fa-google-play"></i>
                        GET IT ON Google Play
                    </a>
                </div>
            </div>
            <div class="phone-mockups">
                <div class="phone-mockup">
                    <div class="phone-screen">
                        <h4>Find Products</h4>
                        <ul>
                            <li>Fresh Fruits and Vegetables</li>
                            <li>Cooking Oil</li>
                            <li>Meat & Fish</li>
                            <li>Bakery & Sweets</li>
                        </ul>
                    </div>
                </div>
                <div class="phone-mockup">
                    <div class="phone-screen">
                        <h4>Natural Red Apple</h4>
                        <p>$2.99</p>
                        <button>Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Instagram Section -->
    <section class="instagram-section">
        <div class="section-header">
            <h2 class="section-title">ابعونا على الانستغرام</h2>
        </div>
        <div class="instagram-grid">
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
                <div class="instagram-icon">
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1566385101042-1a0aa0c1268c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
            </div>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
            </div>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
            </div>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
            </div>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=300&q=80"
                    alt="Instagram">
            </div>
        </div>
        <div class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="عنوان بريدك الإلكتروني">
            <button class="newsletter-btn">سجل دخولك الآن</button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>منتجاتنا</h3>
                <div class="products-grid-footer">
                    <div class="product-thumb">
                        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                            alt="Product">
                    </div>
                    <div class="product-thumb">
                        <img src="https://images.unsplash.com/photo-1566385101042-1a0aa0c1268c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                            alt="Product">
                    </div>
                    <div class="product-thumb">
                        <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                            alt="Product">
                    </div>
                    <div class="product-thumb">
                        <img src="https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80"
                            alt="Product">
                    </div>
                </div>
            </div>
            <div class="footer-column">
                <h3>حسابي</h3>
                <ul>
                    <li><a href="#">حسابي</a></li>
                    <li><a href="#">سجل الطلبات</a></li>
                    <li><a href="#">سلة التسوق</a></li>
                    <li><a href="#">قائمة الرغبات</a></li>
                    <li><a href="#">الإمدادات</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>جوايل فرش</h3>
                <ul>
                    <li><a href="#">حول</a></li>
                    <li><a href="#">المتجر</a></li>
                    <li><a href="#">تفاصيل المنتج</a></li>
                    <li><a href="#">تتبع الطلب</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>مساعدة</h3>
                <ul>
                    <li><a href="#">اتصل بنا</a></li>
                    <li><a href="#">الأسئلة الشائعة</a></li>
                    <li><a href="#">الشروط والأحكام</a></li>
                    <li><a href="#">سياسة الخصوصية</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>حول المتجر</h3>
                <p>نحن ملتزمون بتقديم أفضل المنتجات الطازجة والعضوية لعملائنا مع ضمان الجودة والخدمة المتميزة.</p>
                <div class="contact-info">
                    <p>(219) 555-0114</p>
                    <p>info@gwaylefresh.com</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="social-links-footer">
                <a href="#" class="social-link">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-pinterest"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
            <div>
                <p>© 2025 جوايل فرش - جميع الحقوق محفوظة.</p>
            </div>
            <div class="payment-methods">
                <span class="payment-icon">Apple Pay</span>
                <span class="payment-icon">Visa</span>
                <span class="payment-icon">Discover</span>
                <span class="payment-icon">Mastercard</span>
                <span class="payment-icon">Secure Payment</span>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Simple cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');
            const cartBadge = document.querySelector('.cart-badge');
            let cartCount = 3;

            addToCartBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    cartCount++;
                    cartBadge.textContent = cartCount;

                    // Add animation
                    btn.style.background = '#16a34a';
                    setTimeout(() => {
                        btn.style.background = '#22c55e';
                    }, 200);
                });
            });

            // Search functionality
            const searchInput = document.querySelector('.search-input');
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value;
                    if (searchTerm.trim()) {
                        alert('البحث عن: ' + searchTerm);
                    }
                }
            });
        });
    </script>
</body>

</html>
