<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>الموقع الرسمي للملكة العربية السعودية </title>
    <link rel="stylesheet" type="text/css" href="ksa2.css">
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
            <h1>المعالم السياحية في المملكة</h1>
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

<!--   معالم تراثية   -->
<section class="heritage-section" id="as">
    <h3>المعالم التاريخية والأثرية:</h3>
  
    <div class="heritage-card">
      <img src="imges/مدائن صالح.jpg" alt="مدائن صالح">
      <div class="heritage-text">
        <h4>مدائن صالح (الحِجر) – العُلا</h4>
        <p>مدائن صالح، المعروفة أيضًا باسم "الحِجر"، هي أحد أبرز المواقع الأثرية في المملكة العربية السعودية، وتقع في محافظة العُلا شمال غرب المملكة. تعتبر مدائن صالح أول موقع سعودي يُدرج ضمن قائمة اليونسكو للتراث العالمي عام 2008.</p>
      </div>
    </div>
  
    <div class="heritage-card">
      <img src="imges/الدرعية 7.jpg" alt="الدرعية التاريخية">
      <div class="heritage-text">
        <h4>الدرعية التاريخية – الرياض</h4>
        <p>الدرعية هي العاصمة الأولى للدولة السعودية الأولى، تقع في منطقة الرياض. تشتهر بموقعها التاريخي وبكونها مركزًا حضاريًا قديمًا، وتضم العديد من المعالم التراثية مثل حي الطريف.</p>
      </div>
    </div>
  
    <div class="heritage-card">
      <img src="imges/جدة.jpg" alt="جدة التاريخية">
      <div class="heritage-text">
        <h4>جدة التاريخية (البلد) – جدة</h4>
        <p>تعد جدة التاريخية من أبرز الوجهات التراثية في المملكة، وتضم مباني حجازية تقليدية وأسواقًا شعبية مميزة مثل باب مكة وبيت نصيف.</p>
      </div>
    </div>
  </section>

<!--   معالم طبيعية  -->  
   <section id="aq">
    <h3>المعالم الطبيعية:</h3>
    <ul class="places-list">
        <li onclick="toggleDescription(this)">
            <h4>جبال فيفاء – جازان</h4>
            <img src="imges/جبال فيفاء.jpg" alt="جبال فيفاء" width="100" height="100">
            <p class="description">تقع جبال فيفاء في منطقة جازان جنوب المملكة، وتتميز بتضاريسها الجبلية الوعرة والمناظر الطبيعية الخلابة. تعتبر فيفاء من أبرز مناطق السياحة في المملكة بفضل جبالها، مزارعها المدرّجة، والطقس المعتدل.</p>
        </li>

        <li onclick="toggleDescription(this)">
            <h4>وادي لجب – جازان</h4>
            <img src="imges/وادي لجب.jpg" alt="وادي لجب" width="100" height="100">
            <p class="description">وادي لجب هو وادٍ ضيق يقع في منطقة جازان أيضًا، يتميز بمناظره الطبيعية المدهشة والجداول المائية. يُعتبر المكان نقطة جذب للمغامرين وعشاق الطبيعة، ويمكن للزوار الاستمتاع بالمشي في الوادي أو السباحة في بركاته.</p>
        </li>

        <li onclick="toggleDescription(this)">
            <h4>حافة العالم – الرياض</h4>
            <img src="imges/حافة العالم.jpg" alt="حافة العالم" width="100" height="100">
            <p class="description">حافة العالم هي منطقة طبيعية مدهشة تقع بالقرب من الرياض، وتتمتع بمشاهد بانورامية شاسعة للمناظر الصحراوية الواسعة، وتتميز بصخورها الجبلية المنحدرة. هي واحدة من الأماكن التي تبرز جمال الطبيعة في السعودية.</p>
        </li>

        <li onclick="toggleDescription(this)">
            <h4>جبال السودة – أبها</h4>
            <img src="imges/جبال السودة.jpg" alt="جبال السودة" width="100" height="100">
            <p class="description">تقع جبال السودة في منطقة عسير، وهي من أعلى القمم الجبلية في المملكة. تشتهر بالضباب والطقس البارد في الصيف، مما يجعلها وجهة مميزة للزيارة في فصل الصيف. كما توفر إطلالات رائعة على مدينة أبها والجبال المحيطة.</p>
        </li>
    </ul>

    <script>
function toggleDescription(item) {
    const paragraph = item.querySelector('.description');
    paragraph.classList.toggle('show');
}

document.addEventListener("DOMContentLoaded", function() {
    const firstItem = document.querySelector('.places-list li');
    if (firstItem) {
        const firstDesc = firstItem.querySelector('.description');
        if (firstDesc) firstDesc.classList.add('show');
    }
});

    </script>
    </section>

<!--   الترفيه --> 

<section class="places-section" id="az">
    <h3>المعالم الحديثة والترفيهية:</h3>
    <details open>
        <summary>بوليفارد رياض سيتي – الرياض</summary>
        <img src="imges/بوليفارد.jpg" alt="بوليفارد رياض سيتي" width="100" height="100">
        <p>بوليفارد الرياض هو مشروع ترفيهي وتجاري في الرياض، ويعد واحدًا من أكبر المشاريع الحديثة في المملكة. يتضمن العديد من المطاعم، المحلات التجارية، مناطق الترفيه والمرافق الثقافية. يعد من أبرز وجهات السياحة والرفاهية في الرياض.</p>
    </details>

    <details>
        <summary>برج المملكة – الرياض</summary>
        <img src="imges/برج المملكة.jpg" alt="برج المملكة" width="100" height="100">
        <p>برج المملكة هو واحد من أشهر المعالم المعمارية في الرياض. يبلغ ارتفاعه 302 مترًا، ويضم مركزًا تجاريًا، فندقًا، ومرافق سكنية. يعتبر البرج من أبرز المباني في المدينة ويضم أيضًا "جسر السماء" الذي يوفر إطلالات بانورامية للرياض.</p>
    </details>

    <details>
        <summary>مدينة نيوم – المستقبل</summary>
        <img src="imges/مدينة نيوم.jpg" alt="مدينة نيوم" width="100" height="100">
        <p>مدينة نيوم هي مشروع ضخم تحت التطوير يقع في أقصى شمال غرب المملكة، وهو مشروع مستقبلي يهدف إلى بناء مدينة ذكية تعتمد على التكنولوجيا المتقدمة. سيشمل العديد من القطاعات مثل السياحة، والطاقة المتجددة، والابتكار.</p>
    </details>
</section>
   
<!--   الشواطئ--> 
<section id="ax">
<h3>الشواطئ والجزر السياحية:</h3>
<ul class="beaches-list">
    <li>
        <h4>شاطئ أملج – البحر الأحمر</h4>
        <img src="imges/شاطئ املج.jpg" alt="شاطئ أملج" width="100" height="100">
        <p>شاطئ أملج يقع في منطقة تبوك، وهو وجهة سياحية مشهورة لشواطئه البيضاء الجميلة. يُعتبر شاطئ أملج مكانًا مثاليًا للسباحة، الغطس، وركوب القوارب، ويستقطب السياح بمياه البحر الزرقاء الصافية.</p>
    </li>

    <li>
        <h4>جزيرة فرسان – جازان</h4>
        <img src="imges/جزيرة فرسان.jpg" alt="جزيرة فرسان" width="100" height="100">
        <p>جزيرة فرسان هي مجموعة جزر تقع في البحر الأحمر بالقرب من مدينة جازان. تشتهر بتنوع الحياة البحرية، والشواطئ الرملية، والموقع الطبيعي الخلاب. توفر الجزيرة فرصًا للاستمتاع بالغوص والغطس.</p>
    </li>

    <li>
        <h4>شاطئ نصف القمر – الخبر</h4>
        <img src="imges/شاطئ نصف القمر.jpg" alt="شاطئ نصف القمر" width="100" height="100">
        <p>شاطئ نصف القمر يقع في المنطقة الشرقية، ويعد من أشهر الشواطئ في المملكة. يتميز برماله الذهبية ومياهه الصافية، وهو مكان مناسب للسباحة، التخييم، والأنشطة البحرية المختلفة.</p>
    </li>
</ul>
</section>
<!--   الدين--> 
   <section id="lam">
<h3>السياحة الدينية:</h3>
<ul class="religious-tourism">
    <li>
        <div class="content">
            <div class="text">
                <h4>المسجد الحرام – مكة المكرمة</h4>
                <p>المسجد الحرام هو أقدس مسجد في الإسلام، يقع في مكة المكرمة. يضم الكعبة المشرفة، وهي وجهة الحج الرئيسية للمسلمين في جميع أنحاء العالم. يعتبر المسجد الحرام مكانًا مقدسًا للمسلمين لأداء الصلاة والطواف.</p>
            </div>
            <div class="image">
                <img src="imges/المسجد الحرام.jpg" alt="المسجد الحرام" width="150" height="150">
            </div>
        </div>
    </li>

    <li>
        <div class="content">
            <div class="text">
                <h4>المسجد النبوي – المدينة المنورة</h4>
                <p>المسجد النبوي يقع في المدينة المنورة، وهو ثاني أقدس مسجد في الإسلام بعد المسجد الحرام. يضم قبر النبي محمد صلى الله عليه وسلم، ويعد مكانًا هامًا للزيارة والصلاة بالنسبة للمسلمين.</p>
            </div>
            <div class="image">
                <img src="imges/المسجد النبوي.jpg" alt="المسجد النبوي" width="150" height="150">
            </div>
        </div>
    </li>

    <li>
        <div class="content">
            <div class="text">
                <h4>جبل النور – مكة المكرمة</h4>
                <p>جبل النور هو جبل يقع بالقرب من مكة المكرمة، وهو موقع غار حراء، الذي كان يختلي فيه النبي محمد صلى الله عليه وسلم. يعتبر الجبل مكانًا ذو أهمية دينية كبيرة.</p>
            </div>
            <div class="image">
                <img src="imges/جبل النور.jpg" alt="جبل النور" width="150" height="150">
            </div>
        </div>
    </li>
</ul>
</section>
</body>
</html>