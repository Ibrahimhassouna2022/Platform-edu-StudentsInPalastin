<?php

use Illuminate\Support\Facades\Http;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$libraryId = config('services.bunny.library_id');
$apiKey = config('services.bunny.api_key');

echo "\n--- فحص إعدادات BunnyCDN ---\n";
echo "Library ID: " . ($libraryId ? $libraryId : "غير موجود (NULL)") . "\n";
echo "API Key Length: " . ($apiKey ? strlen($apiKey) : "غير موجود") . "\n";
echo "API Key (first 4 chars): " . ($apiKey ? substr($apiKey, 0, 4) . "..." : "N/A") . "\n";

if (!$libraryId || !$apiKey) {
    echo "\n❌ خطأ: البيانات ناقصة في ملف .env أو config/services.php\n";
    exit(1);
}

echo "\nجاري تجربة الاتصال بـ BunnyCDN (إنشاء فيديو تجريبي)...\n";

try {
    $response = Http::withHeaders([
        'AccessKey' => $apiKey,
        'Accept' => 'application/json',
    ])->post("https://video.bunnycdn.com/library/{$libraryId}/videos", [
        'title' => 'Test Video Debug ' . time(),
    ]);

    echo "Status Code: " . $response->status() . "\n";
    echo "Response Body: " . $response->body() . "\n";

    if ($response->successful()) {
        echo "\n✅ تم الاتصال بنجاح! الإعدادات سليمة.\n";
        // تنظيف الفيديو التجريبي
        $guid = $response->json()['guid'] ?? null;
        if ($guid) {
            echo "جاري حذف الفيديو التجريبي ($guid)...\n";
            Http::withHeaders(['AccessKey' => $apiKey])->delete("https://video.bunnycdn.com/library/{$libraryId}/videos/{$guid}");
        }
    } else {
        echo "\n❌ فشل الاتصال. تأكد من أن الـ Library ID ومفتاح الـ API يخصان نفس المكتبة (Stream).\n";
    }

} catch (\Exception $e) {
    echo "\nحدث خطأ في الكود: " . $e->getMessage() . "\n";
}
