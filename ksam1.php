<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>الموقع الرسمي للملكة العربية السعودية </title>
    <link rel="stylesheet" type="text/css" href="ksam1.css">
</head>
<body dir="rtl">

    <header>
        <div class="logo"><a href="#">المملكة العربية السعودية</a></div>
        
        <ul class="nav-links">
            <li><a href="#home">الرئيسية</a></li>
            <li><a href="#about">عن المملكة</a></li>
            <li><a href="#history">تاريخ وثقافة المملكة</a></li>
            <li><a href="#landmarks">معالم السعودية</a></li>
            <li><a href="#vision">رؤية المملكة</a></li>
            <li><a href="#news">الاخبار</a></li>
            <li><a href="#" class="action-btn">تسجيل الدخول</a></li>
        </ul>
        
        <div class="menu-btn" onclick="showSidebar()">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>
    
    <!--   Sidebar   -->
    <div class="sidebar">
        <a href="javascript:void(0)" onclick="hideSidebar()">
            <i class="fa-solid fa-xmark"></i>
        </a>
        <a href="#home">الرئيسية</a>
        <a href="#about">عن المملكة</a>
        <a href="#history">تاريخ وثقافة المملكة</a>
        <a href="#landmarks">معالم السعودية</a>
        <a href="#vision">رؤية المملكة</a>
        <a href="#news">الاخبار</a>
        <a href="#" class="action-btn">تسجيل الدخول</a>
    </div>
    
    <!--   Main Section  -->
    <main>
        <section id="home">
            <h1>ثقافة وتاريخ المملكة العربية السعودية</h1>
        </section>
    </main>
    
    <!--   JavaScript   -->
    <script>
        function showSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.add('show');
        }
    
        function hideSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.remove('show');
        }
    </script>

    <!-- البطاقة -->
    <section class="card" id="history1">
      <div class="center">
        <h2>تأسيس المملكة العربية السعودية</h2>
      </div>
    
      <div class="card-a">
        <!-- البطاقة الأولى -->
        <div class="box">
          <img src="imges/الدولة السعودية الاولى1.jpg" alt="الدولة السعودية الأولى">
          <h5>الدولة السعودية الأولى (1744 - 1818م)</h5>
          <div class="slide-text">
            <ul>
              <li>تأسست عام 1744م (1157هـ) على يد الإمام محمد بن سعود في الدرعية.</li>
              <li>قامت على دعائم الإسلام والتوحيد بعد التحالف مع الشيخ محمد بن عبدالوهاب.</li>
              <li>توسعت الدولة في مناطق نجد، الأحساء، الحجاز وأجزاء من اليمن.</li>
              <li>انتهت بسقوط الدرعية بعد حملة الدولة العثمانية بقيادة إبراهيم باشا عام 1818م.</li>
            </ul>
          </div>
        </div>
    
        <!-- البطاقة الثانية -->
        <div class="box">
          <img src="imges/الدولة السعودية الأولى (1744 - 1818م).jpg" alt="الدولة السعودية الثانية">
          <h5>الدولة السعودية الثانية (1824 - 1891م)</h5>
          <div class="slide-text">
            <ul>
              <li>أعاد الإمام تركي بن عبدالله تأسيس الدولة واتخذ من الرياض عاصمةً لها عام 1824م (1240هـ).</li>
              <li>استمرت تحت حكم آل سعود، لكنها شهدت صراعات داخلية انتهت بسقوطها على يد آل رشيد عام 1891م.</li>
            </ul>
          </div>
        </div>
    
        <!-- البطاقة الثالثة -->
        <div class="box">
          <img src="imges/الدولة السعودية الثالثة.jpg" alt="تأسيس المملكة">
          <h5>تأسيس المملكة العربية السعودية (1932م)</h5>
          <div class="slide-text">
            <ul>
              <li>في 15 يناير 1902م، استعاد الملك عبدالعزيز آل سعود مدينة الرياض وبدأ مسيرة توحيد البلاد.</li>
              <li>استمر في توحيد مناطق المملكة حتى 23 سبتمبر 1932م، حيث أعلن تأسيس المملكة رسميًا.</li>
              <li>اتخذت الرياض عاصمةً لها، واعتمدت الشريعة الإسلامية دستورًا للدولة.</li>
            </ul>
          </div>
        </div>
      </div>
    
      <div class="btn">
        <a href="https://foundingday.sa/stories" target="_blank" class="btna">للمزيد من التفاصيل حول تاريخ المملكة </a>
      </div>
    </section>
    
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const boxes = document.querySelectorAll('.card-a .box');
    
        boxes.forEach(box => {
          const img = box.querySelector('img');
          const slideText = box.querySelector('.slide-text');
    
          img.addEventListener('click', () => {
            slideText.classList.toggle('show');
          });
        });
      });
    </script>

 <!-- التقليدي-->
<section id="TA">
  <div class="full-background">
    <div class="content-wrapper">
      <div class="image-text">
        <img src="imges/الرجال.jpg" alt="علم السعودية">
        <p><strong>للرجال</strong><br>
          يرتدي الرجال الثوب الأبيض في الصيف والثوب الداكن في الشتاء، بالإضافة إلى الشماغ أو الغترة مع العقال.</p>

        <img src="imges/المراة.jpg" alt="علم السعودية">
        <p><strong>للنساء</strong><br>
          تلبس النساء العباءة والحجاب، مع تصاميم متنوعة تعكس الذوق الشخصي والتقاليد المحلية.</p>
      </div>
    </div>
  </div>
  </section>

   <!-- الفنون-->
   <section id="AS">
    <div class="art-container">
      <div class="art-item">
        <img src="imges/العرضة.jpg" alt="العرضة السعودية">
        <div class="art-text">
          <h4>العرضة السعودية</h4>
          <p>رقصة شعبية تتميز بالطبول والشعر الحماسي، وتُقام في المناسبات الوطنية والاحتفالات.</p>
        </div>
      </div>
  
      <div class="art-item">
        <img src="imges/سامري.jpg" alt="السامري">
        <div class="art-text">
          <h4>السامري</h4>
          <p>فن شعبي يجمع بين الغناء والرقص ويؤدى في الاحتفالات الاجتماعية.</p>
        </div>
      </div>
  
      <div class="art-item">
        <img src="imges/الدحة.jpg" alt="المجرور والخبيتي والدحة">
        <div class="art-text">
          <h4>المجرور والخبيتي والدحة</h4>
          <p>من الفنون الشعبية المنتشرة في مناطق مختلفة بالمملكة.</p>
        </div>
      </div>
    </div>
  </section>
  
  <!-- العادات -->
    <section id="AA">
      <div class="culture-container">
        <div class="culture-item">
          <p><span class="culture-name">الكرم والضيافة</span><span class="arabic-colon"></span> <span class="culture-description">يعتبر تقديم القهوة العربية والتمر رمزًا للكرم السعودي.</span></p>
        </div>
        <div class="culture-item">
          <p><span class="culture-name">المجالس</span><span class="arabic-colon"></span> <span class="culture-description">تلعب المجالس دورًا مهمًا في الحياة الاجتماعية، حيث يتم فيها تبادل الأخبار ومناقشة القضايا المختلفة.</span></p>
        </div>
        <div class="culture-item">
          <p><span class="culture-name">الاحتفاء بالأعياد والمناسبات</span><span class="arabic-colon"></span> <span class="culture-description">يتم الاحتفال بعيد الفطر وعيد الأضحى بطرق تقليدية تشمل تبادل الزيارات والعيديات.</span></p>
        </div>
      </div>    
    </section>

      <!-- الاكل-->
       <section id="YU">
        <div class="cuisine-container">
          <p class="cuisine-intro">يتميز المطبخ السعودي بتنوع أطباقه التقليدية، ومن أبرزها:</p>
          <ul class="dish-list">
            <li class="dish-item">
              <img src="imges/كبسة.jpg" alt="صورة الكبسة" class="dish-image">
              <div>
                <p><span class="dish-name">الكبسة</span><span class="arabic-colon"></span> <span class="dish-description">الطبق الوطني المكون من الأرز واللحم والتوابل.</span></p>
              </div>
            </li>
            <li class="dish-item">
              <img src="imges/جريش.jpg" alt="صورة الجريش" class="dish-image">
              <div>
                <p><span class="dish-name">الجريش</span><span class="arabic-colon"></span> <span class="dish-description">طبق تقليدي مصنوع من القمح المهروس واللحم أو الدجاج.</span></p>
              </div>
            </li>
            <li class="dish-item">
              <img src="imges/مندي.jpg" alt="صورة المندي" class="dish-image">
              <div>
                <p><span class="dish-name">المندي</span><span class="arabic-colon"></span> <span class="dish-description">لحم مطبوخ في حفرة تحت الأرض مع الأرز.</span></p>
              </div>
            </li>
            <li class="dish-item">
              <img src="imges/حنيني.jpg" alt="حنيني" class="dish-image">
              <div>
                <p><span class="dish-name">الحنيني</span><span class="arabic-colon"></span> <span class="dish-description">من الحلويات الشعبية المشهورة.</span></p>
              </div>
            </li>
            <li class="dish-item">
              <img src="imges/معصوب.jpg" alt="صورة المعصوب" class="dish-image">
              <div>
                <p><span class="dish-name">المعصوب</span><span class="arabic-colon"></span> <span class="dish-description">من الحلويات الشعبية المشهورة.</span></p>
              </div>
            </li>
          </ul>
        </div>      
       </section>

       <footer>
        <p>&copy; 2025 جميع الحقوق محفوظة.
          عمل المتدربات :لمار الهوساوي -لاما السبيعي - ريهام الغامدي
        </p>
    </footer>
</body>
</html>