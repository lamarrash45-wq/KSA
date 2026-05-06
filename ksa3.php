<?php session_start(); ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>الموقع الرسمي للملكة العربية السعودية </title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #00b894, #55efc4);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      padding: 30px;
      width: 350px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
    }

    .container h2 {
      margin-bottom: 20px;
      color: #00b894;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"],
    input[type="date"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #00b894;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #019c7c;
    }

    .toggle {
      margin-top: 15px;
      font-size: 14px;
      color: #333;
    }

    .toggle span {
      color: #00b894;
      cursor: pointer;
      font-weight: bold;
    }
  </style>
</head>
<body>

    
  <div class="container" id="form-container">
    <!-- سيتم التبديل بين النموذجين هنا -->
  </div>

  <script>
    const container = document.getElementById('form-container');

    function showLogin() {
      container.innerHTML = `
        <h2>تسجيل الدخول</h2>
        <input type="text" placeholder="البريد الإلكتروني" />
        <input type="password" placeholder="كلمة المرور" />
        <button onclick="location.href='KSA.html'">دخول</button>
        <div class="toggle">ليس لديك حساب؟ <span onclick="showRegister()">إنشاء حساب</span></div>
      `;
    }

    function showRegister() {
      container.innerHTML = `
        <h2>إنشاء حساب</h2>
        <input type="text" placeholder="الاسم الكامل" />
        <input type="number" placeholder="رقم الجوال" />
        <input type="email" placeholder="البريد الإلكتروني" />
        <input type="date" placeholder="تاريخ الميلاد" />
        <input type="password" placeholder="كلمة المرور" />
        <button onclick="location.href='KSA.html'">إنشاء</button>
        <div class="toggle">لديك حساب؟ <span onclick="showLogin()">تسجيل الدخول</span></div>
      `;
    }

    // عرض تسجيل الدخول عند تحميل الصفحة
    showLogin();
  </script>
</body>
</html>
