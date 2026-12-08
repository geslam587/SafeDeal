<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

// Include ads module functions for the homepage slider
require_once __DIR__ . '/modules/ads/functions.php';

// Initialize secure session with hardened flags and fingerprinting
initSessionSecurely();

/*
if (isset($_SESSION['booking_success']) && $_SESSION['booking_success'] === true) {
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const bookingMsg = document.getElementById('bookingMsg');
                bookingMsg.textContent = 'تم حجز موعدك بنجاح! شكراً لاختيارك Safe Deal.';
                bookingMsg.style.color = 'green';
            });
          </script>";
    unset($_SESSION['booking_success']);
}
if (isset($_SESSION['booking_error']) && $_SESSION['booking_error'] === true) {
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const bookingMsg = document.getElementById('bookingMsg');
                bookingMsg.textContent = 'حدث خطأ أثناء حجز موعدك. يرجى المحاولة مرة أخرى.';
                bookingMsg.style.color = 'red';
            });
          </script>";
    unset($_SESSION['booking_error']);
}
*/

// Check if user is logged in and redirect to appropriate dashboard
include 'includes/header.php';


// Handle authentication routes
if(isset($_GET['register'])) {
    include 'auth/register.php';
} elseif (isset($_GET['login'])) {
    include 'auth/login.php';
} elseif (isset($_GET['logout'])) {
    include 'auth/logout.php';
} elseif (isset($_GET['manage_ads'])) {
    $adsAction = getGet('action', '');
    if ($adsAction === 'add' || $adsAction === 'edit') {
        include 'modules/ads/form.php';
    } elseif ($adsAction === 'view') {
        include 'modules/ads/view.php';
    } else {
        include 'modules/ads/index.php';
    }
} elseif (isset($_GET['manage_appointments'])) {
    $apptAction = getGet('action', '');
    if ($apptAction === 'add' || $apptAction === 'edit') {
        include 'modules/appointments/form.php';
    } elseif ($apptAction === 'view') {
        include 'modules/appointments/view.php';
    } else {
        include 'modules/appointments/index.php';
    }
} elseif (isset($_GET['manage_users'])) {
    include 'modules/manage_users/index.php';
} elseif (isset($_GET['client_dashboard'])) {
    include 'modules/clients/client_dashboard.php';
} elseif (isset($_GET['admin_dashboard'])) {
    include 'modules/admin/dashboard.php';
} elseif (isset($_GET['ad_details'])) {
    include 'modules/ads/ad_details.php';
} elseif (isset($_GET['all_ads'])) {
    include 'modules/ads/all_ads.php';
} elseif (isset($_GET['terms'])) {
    include 'policies/terms.php';
} elseif (isset($_GET['privacy'])) {
    include 'policies/privacy.php';
// In main index.php
} elseif (isset($_GET['chat_to_ad'])) {
    // Check permissions and auth here...
    include 'modules/chat_to_ad/index.php';
} else {
    // Default homepage content
?>
<main class="container">
  <!-- الرئيسية -->
  <section id="hero">
    <div class="hero">
      <div>
        <span class="badge">توثيق • أمان • شفافية</span>
        <h1>Safe Deal — مكانك الآمن للبيع والشراء</h1>
        <p class="section-desc">أول مركز مؤمّن في مصر لإتمام معاملات البيع والشراء بين الأفراد، بكاميرات موثّقة، وفحص وعدّ نقدي، وعقود جاهزة، ويوفر جميع الخدمات اللازمه لفحص المنتج ....</p>
        <div class="hero-actions">
          <?php if (isLoggedIn()): ?>
          <a href="index.php?client_dashboard&manage_appointments&action=add" class="btn">احجز موعدك الآن</a>
          <a href="index.php?client_dashboard&manage_ads&action=add" class="btn secondary">ضع إعلانك هنا</a>
          <?php else: ?>
          <a href="index.php?login" class="btn">احجز موعدك الآن</a>
          <a href="index.php?login" class="btn secondary">ضع إعلانك هنا</a>
          <?php endif; ?>
        </div>
      </div>

      <!-- مكان الفيديو أو الصورة الكبيرة -->
      <div class="hero-media">
        <!-- فيديو تعريفي -->
        <video controls width="100%" poster="assets/images/cover.png" src="assets/images/safe-deal.mp4">
        </video>
        <!-- <img src="images/hero-image.jpg" alt="صورة تعريفية عن Safe Deal"> -->
      </div>
    </div>
  </section>
</main>

<?php $activeAds = getActiveAds(8); ?>
<?php if (!empty($activeAds)): ?>
<!-- منتجات للبيع -->
<section id="products" class="products-section full-width-slider">
  <div class="section-header" style="display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
      <h2 class="section-title">منتجات للبيع <span class="warn">/</span> اعرض منتجك الآن</h2>
      <p class="section-desc">يمكنك عرض منتجك هنا وبيعه بسهولة.</p>
    </div>
    <a href="index.php?all_ads" class="btn secondary" style="margin-bottom: 12px;">عرض الكل</a>
  </div>

<!-- Blog Slider -->
<div class="blog-slider swiper">
    <div class="swiper-wrapper">
    <?php foreach ($activeAds as $ad): ?>
    <div class="blog-slider__item swiper-slide">
      <div class="blog-slider__img">
        <?php if (!empty($ad['main_image']) && file_exists(PRODUCT_UPLOAD_DIR . $ad['main_image'])): ?>
        <img src="uploads/products/<?php echo htmlspecialchars($ad['main_image']); ?>" alt="<?php echo htmlspecialchars($ad['title']); ?>" loading="lazy">
        <?php else: ?>
        <img src="assets/images/safe-deal-logo.png" alt="<?php echo htmlspecialchars($ad['title']); ?>" loading="lazy">
        <?php endif; ?>
      </div>
      <div class="blog-slider__content">
        <span class="blog-slider__code"><?php echo formatCurrency($ad['price']); ?></span>
        <h2 class="blog-slider__title"><?php echo htmlspecialchars($ad['title']); ?></h2>
        <p class="blog-slider__text"><?php
          $desc = $ad['description'] ?? '';
          echo htmlspecialchars(strlen($desc) > 150 ? substr($desc, 0, 150) . '...' : $desc); ?>
        </p>
        <a href="index.php?ad_details&ad_id=<?php echo $ad['ad_id']; ?>" class="blog-slider__button">شاهد التفاصيل</a>
      </div>
    </div>
    <?php endforeach; ?>
    </div>
    
    <!-- Blog Slider Pagination/Dots -->
    <div class="blog-slider__pagination swiper-pagination"></div>
  </div>
</section>
<?php endif; ?>

<main class="container">
  <!-- خدماتنا -->
  <section id="services">
    <div class="section-header">
      <h2 class="section-title">خدماتنا <span class="slash">/</span> ما الذي نقدمه؟</h2>
      <p class="section-desc">ركائز أساسية تضمن نزاهة كل صفقة.</p>
    </div>
    <div class="grid">
      <div class="card">
        <img src="assets/images/Product-inspection.png" alt="فحص المنتج من قبل متخصصين" class="service-img" loading="lazy">
        <h4>فحص المنتج </h4>
        <p>بالشراكه مع مختصين(مراكز فحص عربيات ، الكترونيات ) نوفر امكانية فحص المنتج  </p>
      </div>

      <div class="card">
        <img src="assets/images/contract.png" alt="عقد بيع" class="service-img" loading="lazy">
        <h4>عقد بيع جاهز</h4>
        <p>كتابة عقد بسيط وواضح يحدّد المسؤوليات ويُثبت الاتفاق.</p>
      </div>
      <div class="card">
        <img src="assets/images/cameras.png" alt="مكان آمن" class="service-img" loading="lazy">
        <h4> مكان مراقب بالكاميرات </h4>
        <p> مكان امن ومراقب بالكاميرات لاستلام وفحص المنتج او استلام اموالك</p>
      </div>
      <div class="card">
        <img src="assets/images/Count-money.png" alt="مراجعة الفلوس" class="service-img" loading="lazy">
        <h4>مراجعة الفلوس بجهاز كشف</h4>
        <p>فحص سريع للتأكد من سلامة العملة قبل إتمام الصفقة.</p>
      </div>
      <div class="card">
        <img src="assets/images/Count-money.png" alt="تسليم المنتج نيابة عنك" class="service-img" loading="lazy">
        <h4>تسليم المنتج نيابة عنك</h4>
        <p>يمكنك ترك المنتج معنا ليتم تسليمه نيابة عنك بأمان.</p>
      </div>
    </div>
  </section>


  <!-- مواقعنا -->
  <section id="locations">
    <div class="section-header">
      <h2 class="section-title">مواقعنا <span class="accent">/</span> اختر الأقرب إليك</h2>
      <p class="section-desc">نوسّع شبكة نقاط الخدمة تدريجياً لتغطية مناطق أكثر.</p>
    </div>
    <div class="locations">
      <div class="loc">
        <div class="card loc-card " style="cursor: pointer;"
          onclick="window.open('https://maps.app.goo.gl/SVPR6MGCuhe7JRrs5', '_blank')"
          >
          <h4>6 أكتوبر- ميدان النجدة- مول المدينة التجاري - اعلي ابو الجوخ</h4>
          <p>الدور الثاني • موقف سيارات متاح • أمن وحراسة</p>
        </div>
      </div>
      <div class="cta-row">
        <?php if (isLoggedIn()): ?>
        <a class="btn secondary" href="index.php?client_dashboard&manage_appointments&action=add">احجز في أقرب نقطة خدمة</a>
        <?php else: ?>
        <a class="btn secondary" href="index.php?login">احجز في أقرب نقطة خدمة</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- شركاؤنا -->
  <section id="partner">
    <div class="section-header">
      <h2 class="section-title">شركاؤنا <span class="warn">/</span> ثقة تمتد</h2>
      <p class="section-desc">نعمل مع شركاء موثوقين لدعم التجربة وضمان الجودة.</p>
    </div>
    <div class="grid">
      <div class="card card-partner"> 
        <img src="assets/images/carNA.png" alt="كارنا لفحص السيارات" class="partner-img" loading="lazy">
        <h5>شركة carNA لفحص السيارات </h5>
      </div>
      <div class="card card-partner"> 
        <img src="assets/images/update.png" alt="شركة update لخدمات الموبايل واللابتوب" class="partner-img" loading="lazy">
        <h5>شركة update لخدمات  الموبايل والكمبيوتر </h5>
      </div>
      <div class="card card-partner"> 
        <img src="assets/images/webket.jpeg" alt="شركة ويب كيت لخدمات الإنترنت" class="partner-img" loading="lazy">
        <h5>شركة WEB KET لخدمات الانترنت </h5>
      </div>
    </div>
  </section>

  <!-- تواصل معنا -->
  <section id="contact">
    <div class="section-header">
      <h2 class="section-title">تواصل معنا</h2>
      <p class="section-desc">نحن هنا للإجابة على أسئلتك ومساعدتك.</p>
    </div>
    <div class="contact">
      <div class="item">
        <strong>واتساب:</strong>
        <p class="section-desc" style="direction: ltr;">
        <a href="https://wa.me/201035807086" target="_blank">+20 103 5807 086</a>
        </p>
      </div>
      <div class="item" >
        <strong>البريد الإلكتروني:</strong>
        <p class="section-desc" style="direction: ltr;">
        <a href="mailto:safedeal27@gmail.com">safedeal27@gmail.com</a>
        </p>
      </div>
    </div>
  </section>
</main>
<?php
}
include 'includes/footer.php';
?>
