<?php

use App\Models\Video;
use Illuminate\Support\Facades\Http;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get the latest video or specific video ID 5
$video = Video::find(5) ?? Video::latest()->first();

if (!$video) {
    echo "No videos found in database.\n";
    exit;
}

echo "Checking Video ID: {$video->id}\n";
echo "Title: {$video->title}\n";
echo "Bunny Video ID: {$video->bunny_video_id}\n";

$apiKey = config('services.bunny.api_key');
$libraryId = config('services.bunny.library_id');

if (!$apiKey || !$libraryId) {
    echo "Error: Config missing.\n";
    exit;
}

echo "\n--- Querying BunnyCDN API ---\n";
$response = Http::withHeaders([
    'AccessKey' => $apiKey,
    'Accept' => 'application/json',
])->get("https://video.bunnycdn.com/library/{$libraryId}/videos/{$video->bunny_video_id}");

if ($response->successful()) {
    $data = $response->json();
    echo "Status: " . ($data['status'] ?? 'N/A') . "\n";
    echo "Encoding Status: " . ($data['encodingStatus'] ?? 'N/A') . "\n";
    echo "Storage Size: " . ($data['storageSize'] ?? 'N/A') . "\n";
    echo "Full Response:\n";
    print_r($data);
} else {
    echo "Failed to connect to BunnyCDN. Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
}
