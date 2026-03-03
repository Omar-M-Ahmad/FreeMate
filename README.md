# FreeMate - نظام فواتير احترافي للمستقلين 🚀

<div align="center">

![FreeMate](https://img.shields.io/badge/FreeMate-v1.0-blue)

![Laravel](https://img.shields.io/badge/Laravel-12.x-red)

![Filament](https://img.shields.io/badge/Filament-5.x-orange)

![PHP](https://img.shields.io/badge/PHP-8.3-purple)

![License](https://img.shields.io/badge/license-Proprietary-blue)

**نظام فواتير عربي أولاً مبني على Laravel 12 و FilamentPHP v5**

[التثبيت السريع](#-تثبيت-سريع-5-دقائق) •
[الميزات](#-الميزات) •
[التوثيق](#-التوثيق)

</div>

---

## 🎯 نظرة عامة

**FreeMate** هو نظام فواتير احترافي مصمم خصيصاً للمستقلين والوكالات الصغيرة في المنطقة العربية.

### لماذا FreeMate؟

✅ **عربي أولاً** - دعم كامل للغة العربية مع RTL  
✅ **Clean Architecture** - كود نظيف وقابل للصيانة  
✅ **Modern Stack** - Laravel 12 + Filament v5  
✅ **Production Ready** - جاهز للاستخدام مباشرة

---

## 🚀 تثبيت سريع (5 دقائق)

```bash
# 1. Clone
git clone https://github.com/Omar-M-Ahmad/FreeMate.git
cd FreeMate

# 2. Install
composer install
npm install

# 3. Setup
cp .env.example .env
php artisan key:generate
touch database/database.sqlite

# 4. Migrate & Seed
php artisan migrate:fresh --seed

# 5. Build & Run
npm run build
php artisan serve
```

**Login:**

```
Admin Panel: http://localhost:8000/admin
Email: admin@freemate.test
Password: password

Client Portal: http://localhost:8000/portal
```

📖 **للتفاصيل:** [دليل التثبيت الكامل](INSTALLATION.md)

---

## ✨ الميزات

### Phase 1 (Current) ✅

<table>
<tr>
<td width="50%">

**إدارة العملاء**

- ✅ CRUD كامل
- ✅ دعم عملات متعددة (SAR, AED, USD)
- ✅ دعم العربية والإنجليزية
- ✅ رفع الصور (Avatars)

**نظام الفواتير**

- ✅ إنشاء فواتير احترافية
- ✅ حسابات آلية (ضرائب 15%، الإجمالي)
- ✅ تصدير PDF (RTL/LTR) باستخدام mPDF
- ✅ ترقيم تسلسلي تلقائي (INV-0001)
- ✅ إرسال الفاتورة عبر الإيميل

</td>

<td width="50%">

**بوابة العملاء (Client Portal)**

- ✅ دخول آمن للعملاء
- ✅ عرض الفواتير الخاصة بهم
- ✅ تحميل PDF مباشرة
- ✅ تعديل الملف الشخصي

**لوحة التحكم والإعدادات**

- ✅ Dashboard بإحصائيات ورسوم بيانية
- ✅ إعدادات الشركة (الاسم، الشعار، البنك)
- ✅ تصدير البيانات إلى Excel
- ✅ نظام أدوار وصلاحيات (Spatie)

</td>
</tr>
</table>

### Phase 2 (Next) 🚧

- 🔜 بوابات دفع (Stripe/PayPal)
- 🔜 الفواتير المتكررة (Recurring Invoices)
- 🔜 تكامل واتساب (WhatsApp Integration)
- 🔜 تقارير محاسبية متقدمة

---

## 🏗️ التقنيات

```
Backend:  Laravel 12 + PHP 8.3
Admin:    FilamentPHP v5 (RTL Support)
Database: MySQL 8.0
PDF:      mPDF (Best Arabic Support)
Frontend: Blade + Livewire + Tailwind
Exports:  Filament Excel
```

---

## 📄 الترخيص

هذا المشروع **Proprietary Software**.
الكود المصدري متاح للشراء والاستخدام بموجب اتفاقية ترخيص. غير مسموح بإعادة توزيعه أو بيعه دون إذن كتابي.

---

## 👨‍💻 المطور

**Omar M. Ahmad**

- GitHub: [@Omar-M-Ahmad](https://github.com/Omar-M-Ahmad)

---

<div align="center">

**صنع بـ ❤️ للمجتمع العربي**

</div>
