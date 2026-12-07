<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamController extends Controller
{
    public function stream(Request $request, Lesson $lesson): StreamedResponse
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $lesson->loadMissing('course');

        // Students can only stream videos from published courses
        if ($user->isStudent() && ! $lesson->course?->isPublished()) {
            abort(403, 'Anda tidak memiliki izin mengakses video ini.');
        }

        if (! $lesson->isVideoReady()) {
            abort(404, 'Video belum tersedia atau masih dalam proses.');
        }

        $path = Storage::disk('local')->path($lesson->video_path);
        $size = filesize($path);
        $mime = $lesson->video_mime ?: 'video/mp4';

        $start = 0;
        $end = $size - 1;
        $status = 200;

        $headers = [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, max-age=3600',
        ];

        $rangeHeader = $request->header('Range');
        if ($rangeHeader && preg_match('/bytes=(\d*)-(\d*)/i', $rangeHeader, $matches)) {
            if ($matches[1] !== '') {
                $start = (int) $matches[1];
            }
            if ($matches[2] !== '') {
                $end = (int) $matches[2];
            }

            if ($start > $end || $start >= $size || $end >= $size) {
                return response()->stream(static function (): void {}, 416, [
                    'Content-Range' => "bytes */{$size}",
                ]);
            }

            $status = 206;
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
        }

        $length = ($end - $start) + 1;
        $headers['Content-Length'] = (string) $length;

        return response()->stream(function () use ($path, $start, $length): void {
            $handle = fopen($path, 'rb');
            if (! $handle) {
                return;
            }

            fseek($handle, $start);
            $bytesRemaining = $length;
            $chunkSize = 1024 * 64;

            while ($bytesRemaining > 0 && ! feof($handle)) {
                $readLength = min($chunkSize, $bytesRemaining);
                echo fread($handle, $readLength);
                $bytesRemaining -= $readLength;
                flush();
            }

            fclose($handle);
        }, $status, $headers);
    }
}
