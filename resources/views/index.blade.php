<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Ultra Lens - CCTV & Laptop Maintenance Store</title>
  <meta name="description" content="Ultra Lens - متجر كاميرات المراقبة وأنظمة CCTV وصيانة اللابتوب. أنظمة أمان متكاملة للمنازل والش[...]
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/maintenance.css') }}">
</head>
<body>
 

  <!-- ===== Navigation ===== -->
    @include('layouts.partials.navbar')


  <!-- ===== Hero Slider ===== -->
  <section class="hero">
    <div class="container">
      <button class="hero-arrow next" id="heroPrev" aria-label="السابق">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <button class="hero-arrow prev" id="heroNext" aria-label="التالي">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      </button>

      <div class="hero-track" id="heroTrack">
        <!-- Slides loaded dynamically from API -->
      </div>

      <div class="hero-dots" id="heroDots"></div>
    </div>
  </section>

<!-- ===== Products ===== -->
<section class="products-section container" id="productsSection">

  <!-- ======= DESKTOP: شريط الترتيب + عدّاد النتائج (الخيار 1) ======= -->
  <div class="section-head">
    <div class="sort-wrap">
      <label class="sort-label" for="sortSelect">ترتيب حسب:</label>
      <select class="sort-select" id="sortSelect" aria-label="ترتيب المنتجات">
        <option value="default">الافتراضي</option>
        <option value="price-asc">السعر: من الأقل إلى الأعلى</option>
        <option value="price-desc">السعر: من الأعلى إلى الأقل</option>
        <option value="name-asc">الاسم: من أ إلى ي</option>
      </select>
    </div>
    <span class="results-count" id="resultsCount">0 منتج تم العثور عليه</span>
  </div>

  <!-- ======= DESKTOP: أيقونات الأقسام ======= -->
  <div class="categories" id="categories"> 
      <!-- جلب التصنيفات من الباكند وعرضها  -->
  </div>

  <!-- ======= MOBILE: شريط أدوات ذكي (الخيار 3) ======= -->
  <div class="mobile-toolbar" id="mobileToolbar">
    <div class="mt-search">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
      <input type="search" id="mtSearch" placeholder="ابحث عن منتج..." aria-label="بحث" />
    </div>
    <div class="mt-row">
      <div class="mt-field">
        <select id="mtCategory" class="mt-select" aria-label="القسم">
          <option value="all">جميع الأقسام</option>
          <!-- جلب التصنيفات من الباكند وعرضها -->
        </select>
      </div>
      <div class="mt-field">
        <select id="mtSort" class="mt-select" aria-label="ترتيب">
          <option value="default">الأحدث</option>
          <option value="price-asc">الأرخص أولاً</option>
          <option value="price-desc">الأغلى أولاً</option>
          <option value="name-asc">حسب الاسم</option>
        </select>
      </div>
    </div>
    <span class="mt-count" id="mtCount">0 منتج</span>
  </div>

  <div class="products-grid" id="productsGrid"></div>
</section>




@include('maintenance-request')

    <!-- ===== Promo Banners ===== -->
  <section class="banners container">
    <div class="banner banner-red">
      <div>
        <span class="banner-tag">عرض خاص</span>
        <h3>أنظمة مراقبة متكاملة للمنازل</h3>
        <a href="#" class="banner-btn">تسوق الآن</a>
      </div>
    </div>
    <div class="banner banner-dark">
      <div>
        <span class="banner-tag">جديد</span>
        <h3>كاميرات لاسلكية ذكية WiFi</h3>
        <a href="#" class="banner-btn">اكتشف المزيد</a>
      </div>
    </div>
  </section>
  
  <!-- ===== Features ===== -->
  <section class="features">
    <div class="container features-inner">
      <div class="feature">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5[...]
         <div><strong>شحن مجاني</strong><span>لكل الطلبات فوق $100</span></div>
      </div>
      <div class="feature">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 2L3 7v6c0 5 3.5 7.5 9 9 5.5-1.5 9-4 9-9V7l-9-5z"/></svg>
        <div><strong>ضمان أصلي</strong><span>على جميع المنتجات</span></div>
      </div>
      <div class="feature">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 12a9 9 0 1018 0 9 9 0 00-18 0z"/><path d="M12 7v5l3 3"/></svg>
        <div><strong>دعم 24/7</strong><span>خدمة عملاء على مدار الساعة</span></div>
      </div>
      <div class="feature">
<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="9"></circle>
    <path d="M12 7v10"></path>
    <path d="M15 9.5c0-1.1-1.3-2-3-2s-3 .9-3 2 1.3 2 3 2 3 .9 3 2-1.3 2-3 2-3-.9-3-2"></path>
</svg>        <div>
            <strong>دفع عند الاستلام</strong>
            <span>متوفر على جميع الطلبات</span>
        </div>      </div>
    </div>
  </section>

  <!-- ===== Footer ===== -->
  @include('layouts.partials.footer')

  <!-- ===== Cart Drawer ===== -->
  @include('layouts.partials.cart-drawer')

  <!-- ===== WhatsApp Float ===== -->
  <a href="https://wa.me/962798467468" class="wa-float" target="_blank" rel="noopener" aria-label="واتساب">
    <svg viewBox="0 0 24 24" width="30" height="30" fill="currentColor"><path d="M12 2a10 10 0 00-8.5 15.2L2 22l4.9-1.3A10 10 0 1012 2zm0 18a8 8 0 01-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1112 2[...]
  </a>

    <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>

</body>
</html>
