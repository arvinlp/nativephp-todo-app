# NativePHP ToDo — Cross-Platform To-Do App (Scaffold)

این پروژه یک اسکِلفولد کامل برای ساخت یک اپ To-Do کراس‌پلتفرم با استفاده از Laravel + NativePHP است.
فایل‌ها و اسکریپت‌ها طوری آماده شده‌اند که کافیست روی سیستم خود دستورات نصب را اجرا کنید تا اپ آماده شود.

## ویژگی‌ها
- Laravel backend (SQLite) — آفلاین و سبک
- Blade + Alpine.js frontend
- TailwindCSS via Vite
- نوتیفیکیشن دسکتاپ با NativePHP
- PWA (manifest + service worker) برای نصب روی موبایل / مرورگر
- پکیج‌بندی آماده برای NativePHP (دستورالعمل‌ها)

## مراحل آماده‌سازی (روی ماشین محلی)
1. **نسخه PHP**: حداقل PHP 8.1 یا 8.2
2. **Composer** را نصب کنید.
3. از ریشه پروژه:

```bash
# اگر پروژه کامل لاراول ندارید، بهتر است از composer پروژه laravel جدید بسازید:
composer create-project laravel/laravel nativephp-todo-app
cd nativephp-todo-app
# سپس محتویات این zip را روی پروژه بازنویسی کنید (مثلاً کپی کنید)
```

4. یا اگر این فولدر را مستقیماً به عنوان پروژه استفاده می‌کنید:
```bash
cd nativephp-todo
composer install
npm install
npm run build   # برای تولید assets
cp .env.example .env
php artisan key:generate
# داده‌کاوی sqlite
touch database/database.sqlite
php artisan migrate
php artisan serve
```

5. برای بسته‌بندی دسکتاپ با NativePHP:
- نصب NativePHP و بسته‌بندی طبق مستندات NativePHP (یا استفاده از nativephp/cli):
```
composer require nativephp/nativephp-laravel
php artisan nativephp:install
# سپس nativephp package commands...
```

## آنچه در این scaffold هست
- app/Models/Todo.php
- app/Http/Controllers/TodoController.php
- database/migrations/2025_01_01_000000_create_todos_table.php
- routes/web.php
- resources/views/*.blade.php
- resources/js/app.js (Alpine)
- resources/css/app.css (Tailwind)
- public/manifest.json, public/sw.js (PWA)
- nativephp/nativephp.php (نمونه تنظیمات)
- README با دستورالعمل

## نکات موبایل (PWA)
مرورگرها می‌توانند PWA را نصب کنند — برای تبدیل به اپ موبایل بومیِ دقیق باید از wrappers مثل Capacitor یا TWA استفاده کنید.

---
در صورت خواستت من میتونم همین الآن یک اسکریپت آماده نصب (برای لینوکس/macOS) هم بنویسم که همه چیزو خودکار کنه.
