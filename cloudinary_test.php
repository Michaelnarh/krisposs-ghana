<?php

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

// Path to a local test image
$file = storage_path('app\public\assets\img\team\michael.jpg');

try {
    // Upload test image to Cloudinary
    $upload = Cloudinary::uploadApi()->upload($file, [
        'folder' => 'krispos_test'
    ]);

    echo "Upload successful!\n";
    echo "Public ID: " . $upload['public_id'] . "\n";
    echo "Secure URL: " . $upload['secure_url'] . "\n";

    // Delete the test image immediately
    Cloudinary::uploadApi()->destroy($upload['public_id']);
    echo "Test image deleted from Cloudinary.\n";

} catch (\Cloudinary\Exception\ApiError $e) {
    echo "Cloudinary API Error: " . $e->getMessage() . "\n";
} catch (\Exception $e) {
    echo "General Error: " . $e->getMessage() . "\n";
}
