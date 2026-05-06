<?php session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="KSA.css">
    <title>الموقع الرسمي للملكة العربية السعودية </title>
    <style>
     .full-background {
  background: linear-gradient(to bottom right, #f3f4f6, #d1e7dd); /* تقدر تستخدم صورة كخلفية هنا */
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 30px;
}

.content-wrapper {
  max-width: 1000px;
  text-align: center;
  color: #222;
}

.image-text {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 30px;
  flex-wrap: wrap;
  justify-content: center;
}

.image-text img {
  width: 400px;
  max-width: 90%;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.strong {
  color: #006c43;
  font-size: 24px;
}

.image-text p {
  font-size: 20px;
  line-height: 1.7;
  max-width: 500px;
}

    @media (max-width: 768px) {
      .section {
        flex-direction: column;
        padding: 20px;
      }

      .text-box, .image-box {
        width: 100%;
      }
    }

    </style>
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

        <?php if(isset($_SESSION['email'])): ?>
            <li><a href="logout.php">تسجيل الخروج</a></li>
        <?php else: ?>
            <li><a href="login.php" class="action-btn">تسجيل الدخول</a></li>
            <li><a href="register.php">إنشاء حساب</a></li>
        <?php endif; ?>
    </ul>

    <div class="menu-btn" onclick="showSidebar()">
        <i class="fa-solid fa-bars"></i>
    </div>
</header>

<!-- Sidebar -->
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

    <?php if(isset($_SESSION['email'])): ?>
        <a href="logout.php">تسجيل الخروج</a>
    <?php else: ?>
        <a href="login.php">تسجيل الدخول</a>
        <a href="register.php">إنشاء حساب</a>
    <?php endif; ?>
</div>


<!--   Main Section  -->
<main>
    <section id="home">
        <h1>المملكة العربية السعودية</h1>
        <p>ترحب بكم في الموقع الرسمي للمملكة</p>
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

<!--   about   -->
<section id="about">
<div class="full-background">
  <div class="content-wrapper">
    <div class="image-text">
      <img src="imges/المملكة 4.jpg" alt="علم السعودية">
      <p>
        <strong style="  color: #006c43; font-size: 24px;">المملكة العربية السعودية</strong><br>
        هي واحدة من أكبر وأهم الدول في منطقة الشرق الأوسط، وهي دولة ذات مكانة دينية واقتصادية وسياسية بارزة. تأسست عام 1932 على يد الملك عبد العزيز بن عبد الرحمن آل سعود، وتُعد اليوم واحدة من أكبر الدول اقتصادياً في العالم العربي.
      </p>
    </div>
  </div>
</div>
</section>

<!--   history   -->
<section id="history" class="culture-section">
    <h2>تاريخ وثقافة المملكة</h2>
    
    <div class="card-container">
      <div class="container">
        <div class="card">
          <img src="imges/الدولة السعودية الثالثة.jpg" alt="دليل الطهي">
          <div class="overlay">
            <h2 class="title">تأسيس المملكة العربية السعودية</h2>
            <a href="ksam1.html#history1"><button>اضغط هنا</button></a>
          </div>
        </div>
    
              <div class="card">
            <img src="imges/اللبس.jpg" alt="دليل الطهي">
            <div class="overlay">
              <h2 class="title">اللباس التقليدي</h2>
              <a href="ksam1.html#TA"><button>اضغط هنا</button></a>
            </div>
          </div>
    
          <div class="card">
            <img src="imges/الفنون.jpg" alt="دليل الطهي">
            <div class="overlay">
              <h2 class="title">الفنون الشعبية</h2>
              <a href="ksam1.html#AS"><button>اضغط هنا</button></a>
            </div>
          </div>
    
          <div class="card">
            <img src="imges/العادات.jpg" alt="دليل الطهي">
            <div class="overlay">
              <h2 class="title">العادات والتقاليد الاجتماعية</h2>
              <a href="ksam1.html#AA"><button>اضغط هنا</button></a>
            </div>
          </div>
    
          <div class="card">
            <img src="imges/الاكل.jpg" alt="دليل الطهي">
            <div class="overlay">
              <h2 class="title">الاكل السعودي</h2>
              <a href="ksam1.html#YU"><button>اضغط هنا</button></a>
            </div>
          </div>
      </div>
    </div>
</section>

  <!--   معالم السعودية   -->
  <section id="landmarks" class="tourism-section">
      <h2>المعالم السياحية في السعودية</h2>
      <div class="tourism-boxes">

        <!-- معلم 1 -->
        <div class="box">
          <div class="video-box">
            <img src="imges/معالم تراثية.jpeg" alt="معالم تراثية" class="thumbnail">
            <video src="video/معالم تراثية - Made with Clipchamp.mp4" loop muted autoplay playsinline></video>
          </div>
          <h3>المعالم التاريخية والأثرية</h3>
          <p>موقع أثري تاريخي يُعد أول موقع سعودي مدرج ضمن قائمة التراث العالمي لليونسكو.</p>
          <div style="margin-top: 40px;">
            <a href="ksa2.html#as" class="more-button">للمزيد </a>
          </div>          
        </div>

        <!-- معلم 2 -->
        <div class="box">
          <div class="video-box">
            <img src="imges/معالم طبيعية.jpg" alt="معالم طبيعية" class="thumbnail">
            <video src="video/معالم طبيعية - Made with Clipchamp.mp4" loop muted autoplay playsinline></video>
          </div>
          <h3>المعالم الطبيعة</h3>
          <p>منطقة ترفيهية حديثة تضم فعاليات، مسارح، ومطاعم فاخرة في قلب الرياض.</p>
          <div style="margin-top: 40px;">
            <a href="ksa2.html#aq" class="more-button">للمزيد</a>
          </div>          
        </div>

        <!-- معلم 3 -->
        <div class="box">
          <div class="video-box">
            <img src="imges/معالم ترفية.jpg" alt="حافة العالم" class="thumbnail">
            <video src="video/معالم ترفيه.mp4" loop muted autoplay playsinline></video>
          </div>
          <h3>المعالم الحديثة والترفيهية</h3>
          <p>منحدر صخري ضخم يتمتع بإطلالة بانورامية ساحرة على الصحراء، وجهة محبي المغامرة.</p>
          <div style="margin-top: 40px;">
            <a href="ksa2.html#az" class="more-button">للمزيد</a>
          </div>          
        </div>

        <!-- معلم 4 -->
        <div class="box">
          <div class="video-box">
            <img src="imges/شواطئ السعودية.jpg" alt="حافة العالم" class="thumbnail">
            <video src="video/تصوير جوي شواطئ أملج تبوك.mp4" loop muted autoplay playsinline></video>
          </div>
          <h3>الشواطئ والجزر السياحية</h3>
          <p>منحدر صخري ضخم يتمتع بإطلالة بانورامية ساحرة على الصحراء، وجهة محبي المغامرة.</p>
          <div style="margin-top: 40px;">
            <a href="ksa2.html#ax" class="more-button">للمزيد</a>
          </div>          
        </div>

        <!-- معلم 5 -->
        <div class="box">
          <div class="video-box">
            <img src="imges/معالم دينية.jpg" alt="حافة العالم" class="thumbnail">
            <video src="video/السياحة الدينية في السعودية.mp4" loop muted autoplay playsinline></video>
          </div>
          <h3>السياحة الدينية</h3>
          <p>منحدر صخري ضخم يتمتع بإطلالة بانورامية ساحرة على الصحراء، وجهة محبي المغامرة.</p>
          <div style="margin-top: 40px;">
            <a href="ksa2.html#lam" class="more-button">للمزيد</a>
          </div>          
        </div>

      </div>
  </section>

  <!-- رؤية المملكة-->
  <section class="vision-section" id="vision">
    <div class="overlay">
    <h2>رؤية المملكة العربية السعودية 2030</h2>
    <p>رؤية السعودية 2030 هي خطة طموحة أطلقها ولي العهد الأمير محمد بن سلمان في عام 2016، وتهدف إلى تنويع الاقتصاد السعودي وتقليل الاعتماد على النفط، بالإضافة إلى تطوير قطاعات مختلفة مثل السياحة، الترفيه، التكنولوجيا، والاستثمار، وتعزيز مكانة المملكة عالميًا.</p>

    <h3>أهداف رؤية 2030</h3>
    <p>تسعى الرؤية إلى تحقيق ثلاثة محاور رئيسية:</p>
    <ol>
      <li>مجتمع حيوي: تحسين جودة الحياة من خلال تطوير الخدمات الصحية، التعليمية، والترفيهية.</li>
      <li>اقتصاد مزدهر: تنويع مصادر الدخل، دعم القطاع الخاص، وتحفيز الابتكار.</li>
      <li>وطن طموح: تعزيز الشفافية، كفاءة العمل الحكومي، وتعزيز الهوية الوطنية.</li>
    </ol>

    <h3>أبرز مشاريع رؤية 2030</h3>
    <ol>
      <li>مشاريع اقتصادية وتنموية</li>
      <ul>
        <li>نيوم: مدينة مستقبلية تعتمد على التقنيات الذكية والطاقة المتجددة.</li>
        <li>ذا لاين: مدينة خالية من الانبعاثات الكربونية في نيوم، تعتمد على التكنولوجيا المستدامة.</li>
        <li>البحر الأحمر: مشروع سياحي فاخر يعتمد على الطبيعة الخلابة والجزر البكر.</li>
        <li>القدية: وجهة ترفيهية ورياضية وثقافية تهدف إلى جذب السياح والاستثمارات.</li>
      </ul>
      <li>تطوير السياحة والترفيه</li>
      <ul>
        <li>تسهيل التأشيرات السياحية لزيادة عدد الزوار.</li>
        <li>تطوير الفعاليات الثقافية والمواسم مثل موسم الرياض، موسم جدة، وموسم العلا.</li>
        <li>ترميم المواقع الأثرية مثل الدرعية التاريخية، العلا، وجدة التاريخية.</li>
      </ul>
      <li>تعزيز الاقتصاد والتقنية</li>
      <ul>
        <li>أرامكو السعودية: إدراج جزء من أسهمها في السوق المالي لتعزيز الاقتصاد.</li>
        <li>دعم ريادة الأعمال: توفير بيئة داعمة للشركات الناشئة والابتكار.</li>
        <li>تطوير البنية التحتية: إنشاء قطارات، طرق ذكية، ومشاريع مستدامة للطاقة.</li>
      </ul>
      <li>تمكين المرأة والشباب</li>
      <ul>
        <li>تعزيز دور المرأة في سوق العمل.</li>
        <li>دعم الكفاءات السعودية وإعداد جيل من القادة الشباب.</li>
      </ul>
    </ol>
  </div>
  </section>

  <!-- الاخبار-->
  <section class="news-section" id="news">
    <h2>آخر الأخبار</h2>
    <div class="news-container">
  
      <div class="news-card">
        <img src="imges/العلا.jpeg" alt="خبر 1">
        <div class="news-content">
          <a href="https://www.spa.gov.sa/N2244228"><h3>افتتاح مهرجان العلا الثقافي</h3></a>
          <p>انطلق مهرجان العلا السنوي بحضور آلاف الزوار، ويضم فعاليات تراثية وسياحية.</p>
          <span class="date">2025/04/15</span>
        </div>
      </div>
  
      <div class="news-card">
        <img src="imges/رؤية.jpeg" alt="خبر 2">
        <div class="news-content">
          <a href="https://www.mewa.gov.sa/ar/MediaCenter/News/Pages/44421444.aspx"><h3>رؤية 2030 تدعم الاستدامة في الزراعة</h3></a>
          <p>برامج جديدة لدعم مزارعي النخيل وتحقيق الاكتفاء الذاتي في المنتجات الوطنية.</p>
          <span class="date">2025/04/12</span>
        </div>
      </div>
  
      <div class="news-card">
        <img src="imges/نيوم ب.jpeg" alt="خبر 3">
        <div class="news-content">
          <a href="https://www.neom.com/ar-sa/our-business/sectors/sport"><h3>نيوم تعلن عن أول فعالية رياضية كبرى</h3></a>
          <p>تنظم مدينة نيوم ماراثونًا عالميًا بمشاركة رياضيين من أكثر من 40 دولة.</p>
          <span class="date">2025/04/10</span>
        </div>
      </div>
  
    </div>
  </section>
  
   <!-- التواصل-->
  <form>
    <fieldset> 
      <legend>للتواصل معنا </legend>
      <label for="username ">اسم المستخدم :</label><br>
      <input type="text" name="username"><br>
      <label for="email"> البريد الالكتروني :</label><br>
      <input type="email"  name="email" ><br>
      <p> الملاحظات </p>
      <textarea name="nots" cols="10" rows="5"></textarea><br>
      <input type="submit" value="ارسال">
  </fieldset>
 </form>

    <footer>
        <p>&copy; 2025 جميع الحقوق محفوظة.
          عمل المتدربات :لمار الهوساوي -لاما السبيعي - ريهام الغامدي
        </p>
    </footer>
  </div>
</body>
</html>
