# وحدة المهام والمراجعات (Assignments & Reviews Module)

وحدة متكاملة في Laravel لإدارة مراجعة المهام وتقييمها من قِبل المدربين مع ضمان سلامة البيانات، الصلاحيات، والاختبارات المؤتمتة.

## المزايا الرئيسية
- **التحقق من صحة البيانات (Validation):** عبر `StoreAssignmentReviewRequest` للتحقق من `score` (0 إلى 100)، و`decision` (`approved` أو `needs_revision`)، و`feedback`.
- **التفويض والصلاحيات (Authorization):** عبر `AssignmentPolicy@review` للسماح للمدرب المعين فقط بإضافة مراجعة ومنع الطلاب والمدربين الآخرين (`403 Forbidden`).
- **معاملة قاعدة بيانات (Database Transaction):** استخدام `DB::transaction` في `AssignmentReviewController@store` لحفظ المراجعة وتحديث حالة المهمة (`status`) بشكل ذري.
- **اختبارات الميزات (Feature Tests):** تغطية مسارات النجاح، منع الطالب، فشل التحقق، والتراجع عن المعاملة عند حدوث خطأ.

## نقطة النهاية (Endpoint)
- `POST /api/assignments/{assignment}/reviews` (يتطلب مصادقة `auth:sanctum`)

### مثال جسم الطلب (Request Body)
```json
{
  "score": 88,
  "decision": "approved",
  "feedback": "تنفيذ جيد جداً، يرجى الانتباه لتوثيق الدوال."
}
