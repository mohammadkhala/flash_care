# الرفع على المتاجر (Google Play أولاً)

آخر تحديث: 2026-11-29

## الهوية

| التطبيق | Package (Android) | Bundle ID (iOS) |
|---------|-------------------|-----------------|
| المريض | `com.nabdh.nabdh_patient` | `com.nabdh.nabdhPatient` |
| الأخصائي | `com.nabdh.nabdh_therapist` | `com.nabdh.nabdhTherapist` |

> اسم الـ Package لا يتغير بعد أول رفع على Google Play.

## مفاتيح التوقيع (Upload key) — لا تُحذف ولا تُرفع على GitHub

| التطبيق | المجلد | SHA-1 (upload) |
|---------|--------|----------------|
| المريض | `~/Keys/nabd/patient_app/` | `2A:73:AB:AF:48:92:36:59:2F:0D:C6:FD:7E:2B:D8:78:4F:8E:11:4D` |
| الأخصائي | `~/Keys/nabd/therapist_app/` | `7A:A0:D3:28:0A:9C:B5:51:19:43:FF:5D:B6:27:D0:29:04:3F:51:82` |

- كل مجلد فيه: `upload-keystore.jks` + `key.properties` (كلمة المرور) + `upload_certificate.pem`.
- نسخة من `key.properties` في `nabdh_*/android/key.properties` (مستثناة من git). بدونها يُبنى التطبيق بمفتاح debug ويرفضه Google Play.
- **احفظ مجلد `~/Keys/nabd/` نسخة احتياطية خارج الجهاز** (Drive/قرص). ضياع المفتاح = لا تحديثات (يمكن طلب إعادة تعيين من Google لكنها بطيئة).
- عند إنشاء التطبيق في Play Console اختر **Play App Signing** (الافتراضي). Google يوقّع النسخة النهائية بمفتاحه.

## البناء للرفع (AAB)

```bash
cd nabdh_patient   && flutter build appbundle --release
cd nabdh_therapist && flutter build appbundle --release
# الناتج: build/app/outputs/bundle/release/app-release.aab
```

رفع الإصدار: زِد `version:` في `pubspec.yaml` (مثلاً `1.0.1+2`) — رقم البناء بعد `+` يجب أن يزيد في كل رفع.

## روابط مطلوبة في Play Console

| الحقل | الرابط |
|-------|--------|
| Privacy policy | https://doctor.baitpait.space/privacy |
| Delete account URL (Data safety) | https://doctor.baitpait.space/delete-account |
| Terms | https://doctor.baitpait.space/terms |

- نص الخصوصية والشروط من لوحة التحكم ← الصفحات (نفس ما يظهر في التطبيق).
- صفحة حذف الحساب: رقم الهاتف + كلمة المرور ← حذف فوري (نفس منطق الحذف في التطبيق، `AccountDeletionService`)، محدودة 5 محاولات/دقيقة.
- حذف الحساب داخل التطبيقين: الملف الشخصي ← «حذف الحساب نهائياً» (`DELETE /api/account`).

## الصلاحيات (للإقرارات في Play Console)

- **أُزيلت:** `READ_MEDIA_IMAGES` / `READ_MEDIA_VIDEO` (يرفضها Google؛ اختيار الصور يتم بمنتقي النظام). `READ_EXTERNAL_STORAGE` حتى Android 12 فقط.
- **تحتاج تبريراً:** `USE_FULL_SCREEN_INTENT` (شاشة المكالمة الواردة — تطبيق مكالمات)، `SYSTEM_ALERT_WINDOW` و `REQUEST_IGNORE_BATTERY_OPTIMIZATIONS` (وصول المكالمة والتطبيق مغلق)، الموقع (المريض: الخريطة ومشاركة الموقع في المحادثة؛ الأخصائي: موقع العيادة)، الكاميرا والميكروفون (مكالمات فيديو/صوت).
- التطبيق صحي: يلزم تعبئة **Health apps declaration** في Play Console.

## مفاتيح الطرف الثالث — فحص 2026-11-29

| الخدمة | أين | النتيجة |
|--------|-----|---------|
| Google Maps | التطبيقان (`AndroidManifest.xml`) + لوحة التحكم (`admin/map`, `admin/therapists/edit`) | **مفتاح جديد** (ينتهي بـ `…FbLIM`) — القديم كان مرفوضاً (الفوترة غير مفعّلة). الجديد: Geocoding ✅، خريطة الويب (Maps JavaScript) ✅، **خريطة Android في تطبيق المريض على المحاكي ✅** (10 أخصائيين على الخريطة، بلا أخطاء مفتاح). تطبيق الأخصائي لا يعرض خريطة (يأخذ الموقع فقط) |
| Firebase (FCM) | السيرفر `storage/app/firebase-credentials.json` + `google-services.json` | مشروع `nabd-3e72e` في الثلاثة ✅ · توكن OAuth ✅ · إرسال تجريبي `validate_only` لتوكن أخصائي #24 ومريض #31 ✅ (لم يصل شيء للجوال) |
| Agora | App ID في التطبيقين + `AGORA_APP_ID/CERTIFICATE` على السيرفر | App ID متطابق ✅ · توكن من السيرفر ← عميلان انضمّا ورأى كل منهما الآخر ✅ |
| WaSender (واتساب OTP) | `WASENDER_API_KEY` على السيرفر | `GET /api/status` ← `connected` ✅ |
| AWS / البريد | `.env` | غير مستخدمة (`FILESYSTEM_DISK=local`, `MAIL_MAILER=log`) |

**بعد التأكد من الخريطة على الجهاز:** قيّد مفتاح Maps في Google Cloud — تطبيقات Android بالـ package وبصمات SHA-1 (الرفع أعلاه + Play App Signing + debug)، ومواقع الويب `doctor.baitpait.space/*`. أو مفتاحان منفصلان (Android / ويب).

## حسابات مراجعة المتجر (للـ App access في Play Console)

| التطبيق | الهاتف | ملاحظات |
|---------|--------|---------|
| المريض | `+970 590000101` | مستخدم #43، الملف مكتمل |
| الأخصائي | `+970 590000102` | مستخدم #44 / أخصائي #16 «حساب مراجعة (تجريبي)»، مفعّل، عيادة في رام الله (إحداثيات)، مواعيد الأحد–الخميس: عيادة 9–13، أونلاين 16–20 |

- الدخول برقم الهاتف + كلمة المرور (بدون OTP). **كلمات المرور في `~/Keys/nabd/store-review-accounts.txt` فقط** — ليست في git.
- تم التحقق من الدخول عبر API الإنتاج ✅ (2026-11-29).
- الأخصائي التجريبي ظاهر للمرضى الحقيقيين في البحث (غير مميّز). بعد اعتماد المتجر يمكن إيقافه من لوحة التحكم.

## Foreground services (إقرار في Play Console)

بعد حذف خدمة مشاركة الشاشة من Agora (غير مستخدمة)، المتبقي: `phoneCall` و `camera` و `microphone` (مكالمات الفيديو/الصوت عبر flutter_callkit_incoming) — يلزم إقرار «Foreground service types» مع وصف وفيديو قصير لمكالمة.

## النشر على السيرفر — 2026-11-29

ملفات فقط (بدون migrate وبدون حذف): صفحات `/privacy` `/terms` `/delete-account` + `AccountDeletionService` + مفتاح الخرائط في لوحة التحكم. كل الروابط ترجع 200 ✅.

## المحاكي (ملاحظة)

شغّل المحاكي من التيرمنال العادي، لا من بيئة مقيّدة: بدون تسريع المعالج (`hvf is not enabled`) يعلق في الإقلاع. المحاكي المعتمد: `Medium_Phone_API_36.1` (حُذفت منه تطبيقات المشاريع الأخرى لتوفير المساحة).

## آخر بناء AAB

2026-11-29 — `1.0.0+1` — سطح المكتب: `NABD-Patient-v1.0.0+1.aab` (117MB) و `NABD-Therapist-v1.0.0+1.aab` (118MB). موقّعان بمفتاح الرفع ✅ · مكتبات arm64 كلها 16KB ✅ · مفتاح الخرائط الجديد ✅ · بدون صلاحيات الصور/الفيديو ومشاركة الشاشة ✅.

## قائمة ما قبل النشر

- [x] مفتاح خرائط جديد بفوترة مفعّلة (2026-11-29)
- [ ] تقييد مفتاح الخرائط بعد التجربة
- [ ] إنشاء التطبيقين في Play Console ورفع الـ AAB على Internal/Closed testing
- [ ] حساب شخصي جديد: تجربة مغلقة 12 مختبِراً × 14 يوماً قبل الإنتاج
- [ ] Data safety + Health apps + Content rating + Target audience
- [ ] لقطات شاشة، أيقونة 512، صورة 1024×500، وصف قصير وطويل
- [x] حساب تجريبي للمراجعين (مريض + أخصائي مفعّل)
- [ ] تحسين نص سياسة الخصوصية (لا يذكر الموقع، المكالمات، Firebase/Agora/Google Maps/WhatsApp، مدة الاحتفاظ)
