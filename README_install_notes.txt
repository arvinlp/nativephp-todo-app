### نکات مهم نصب و پکیج‌بندی

- پس از اجرای `composer install` و `npm install && npm run build`، فایل‌های Frontend در `public/build` قرار می‌گیرند و blade‌ها با @vite آنها را لود می‌کنند.
- برای NativePHP: پس از نصب پکیج nativephp/nativephp-laravel، دستورالعمل رسمی را دنبال کنید تا اپ را به صورت باینری برای ویندوز/مک/لینوکس بسته‌بندی کنید.
- برای موبایل (اختیاری): از PWA استفاده کنید و یا اپ وب را با Capacitor بسته‌بندی کنید.
