<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
// ไม่จำเป็นต้องใช้ Request และ File ในโค้ดนี้
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\File;

class CloudinaryTestController extends Controller
{
    public function uploadTest()
    {
        $cloudName = trim(env('CLOUDINARY_CLOUD_NAME'));
        $apiKey = trim(env('CLOUDINARY_API_KEY'));
        $apiSecret = trim(env('CLOUDINARY_API_SECRET'));
        $uploadUrl = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";

        // ตรวจสอบไฟล์
        $pathToFile = base_path('Test.jpg');
        if (!file_exists($pathToFile)) {
            return "Error: Please place 'Test.jpg' in the root of your project.";
        }

        // เตรียม parameters สำหรับ signature
        $timestamp = time();
        $folder = 'test-laravel-upload';

        // วิธีที่ถูกต้องในการสร้าง signature string
        $params_to_sign = [
            'folder' => $folder,
            'timestamp' => $timestamp,
        ];

        // สร้าง signature string ตามรูปแบบที่ Cloudinary ต้องการ
        $signature_string = "folder={$folder}&timestamp={$timestamp}{$apiSecret}";
        $signature = sha1($signature_string);

        Log::info("Signature Data:", [
            'signature_string' => $signature_string,
            'signature' => $signature
        ]);

        $data = [
            'file' => new \CURLFile($pathToFile, 'image/jpeg', 'Test.jpg'),
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
            'folder' => $folder,
        ];
/*
        dd([
            'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
            'api_key' => env('CLOUDINARY_API_KEY'),
            'api_secret' => env('CLOUDINARY_API_SECRET'),
        ]);
*/
        // 4. สั่ง cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $uploadUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // 5. วิเคราะห์ผลลัพธ์
        if ($httpCode === 200) {
            $result = json_decode($response);
            return "SUCCESS! (cURL) File uploaded. URL: <a href='{$result->secure_url}' target='_blank'>{$result->secure_url}</a>";
        } else {
            Log::error("cURL Cloudinary Test Failed. HTTP Code: {$httpCode}. Response: {$response}");
            return "FAILURE! (cURL) HTTP Code: **{$httpCode}**. Check Laravel logs for full response.";
        }
    }
}