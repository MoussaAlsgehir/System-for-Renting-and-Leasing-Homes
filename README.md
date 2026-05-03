# System-for-Renting-and-Leasing-Homes
# Real Estate System - Backend 🛠️
### Programming Languages Project (2025–2026) - Damascus University

يركز هذا المستودع على الجانب البرمجي الخاص بالخادم (Backend) لمشروع مادة **Programming Languages** في **جامعة دمشق**. تم بناء الحل ليكون نظاماً متكاملاً يحاكي الأنظمة التجارية العالمية في حجز العقارات، مع معالجة تحديات برمجية حقيقية لضمان الاستقرار والأداء العالي.

---

## 🛠 الجوانب التقنية والمميزات (Backend Technical Highlights)

### 🔐 Multi-Role Authentication & Security
*   نظام تسجيل دخول ذكي مبني بواسطة **Laravel** يدعم (**Tenants & Owners**).
*   نظام التحقق من الهوية (**ID Verification**) لضمان أمان البيانات.

### 📅 Booking Engine & Conflict Resolution
*   تطوير خوارزمية ذكية تمنع تضارب الحجوزات (**Anti-Conflict System**) على مستوى القاعدة.
*   نظام سير العمل للموافقة (**Approval System**) يمنح المالك التحكم الكامل.

### 🔎 Advanced Data Filtering
*   محرك بحث متقدم يعتمد على استعلامات **MySQL** المحسنة لدعم الفلترة حسب (**Province, City, Price**).

### 🌍 Full Internationalization (i18n)
*   معالجة خلفية ديناميكية لدعم اللغتين العربية والإنجليزية وتنسيقات (**RTL / LTR**).

### 💬 Real-Time Communication
*   تكامل مع **Firebase** لتوفير نظام رسائل داخلية (**In-App Messaging**).
*   إرسال إشعارات فورية (**Push Notifications**) لمتابعة حالة الحجوزات لحظياً.

### 🛡 Admin Control Panel
*   لوحة تحكم برمجية مخصصة للمشرف (**Admin**) لمراقبة الحسابات والتحقق من البيانات المدخلة.

---

## 💻 Tech Stack (Backend)
*   **Framework:** [Laravel](https://laravel.com)
*   **Database:** MySQL or mongoDB
*   **Real-time & Cloud Services:** Firebase (Messaging & Notifications)

---

## ⚙️ التثبيت والتشغيل (Setup & Installation)

1. **نسخ المستودع (Clone the Repo):**
 ```  
   git clone https://github.com/MoussaAlsgehir/blogs-management-website.git
```
 3. **تحميل المكتبات (Install Dependencies):**
   ```
composer install
npm install
rpm run dev or run build 
   ```
  
 3. **إعداد البيئة (Configure Environment):**
   * قم بنسخ ملف .env.example إلى .env.
   * قم بتحديث بيانات قاعدة البيانات.
   ```
   php artisan key:generate
```




  
 4. **تهجير قاعدة البيانات (Database Migration):**
   ```
   php artisan migrate
   ```
   
  
 5. **تشغيل المشروع (Run Server):**
   ```
   php artisan serve
   ```
