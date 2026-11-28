<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SiteImages
{
    public static function usesCloudinary(): bool
    {
        return config('cloudinary.image_driver') === 'cloudinary';
    }

    public static function store(UploadedFile $file, string $directory, string $field = 'image', string $disk = 'public', string $bag = 'default'): string
    {
        $image = self::storeImage($file, $directory, $field, $disk, $disk === 'local', $bag);

        return $disk === 'local' && $image['image_public_id']
            ? 'cloudinary:'.$image['image_public_id']
            : $image['image'];
    }

    public static function storePortfolioImage(UploadedFile $file, string $directory, string $bag): array
    {
        return self::storeImage($file, $directory, 'images', 'public', true, $bag);
    }

    private static function storeImage(UploadedFile $file, string $directory, string $field, string $disk, bool $private, string $bag): array
    {
        try {
            if (self::usesCloudinary()) {
                $result = self::cloud()->uploadApi()->upload($file->getRealPath(), [
                    'public_id' => 'fixmate/'.$directory.'/'.Str::random(32),
                    'resource_type' => 'image',
                    'type' => $private ? 'authenticated' : 'upload',
                ]);

                return ['image' => $result['secure_url'], 'image_public_id' => $result['public_id']];
            }

            $path = $file->store($directory, $disk);
            if ($path) {
                return ['image' => $path, 'image_public_id' => null];
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        throw ValidationException::withMessages([$field => 'تعذر حفظ الصورة. حاول مرة أخرى.'])->errorBag($bag);
    }

    public static function privateAccountImage(int $accountId, ?string $image): bool
    {
        return is_string($image) && preg_match(
            '~\Acloudinary:fixmate/profile-photos/'.$accountId.'/[a-zA-Z0-9]{32}\z~',
            $image,
        ) === 1;
    }

    public static function privateResponse(string $image): StreamedResponse
    {
        return self::authenticatedResponse(substr($image, strlen('cloudinary:')));
    }

    public static function authenticatedResponse(string $publicId): StreamedResponse
    {
        $url = self::cloud()->image($publicId)
            ->deliveryType('authenticated')->signUrl(true)->secure(true)->toUrl();
        $response = Http::connectTimeout(5)->timeout(15)->get($url);
        $type = $response->header('Content-Type');
        abort_unless($response->successful() && in_array($type, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'], true), 404);

        return response()->stream(fn () => print($response->body()), 200, [
            'Content-Type' => $type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function discardPortfolioImage(array $image, string $directory): void
    {
        if ($image['image_public_id'] === null) {
            self::delete($image['image'], $directory);
            return;
        }

        self::delete('cloudinary:'.$image['image_public_id'], $directory, 'local');
    }

    public static function delete(?string $image, string $directory, string $disk = 'public'): void
    {
        if (! $image) {
            return;
        }

        try {
            $cloud = (string) parse_url((string) config('cloudinary.cloud_url'), PHP_URL_HOST);
            $folder = preg_quote('fixmate/'.$directory, '~');
            $prefix = $disk === 'local' ? 'cloudinary:' : 'https://res\.cloudinary\.com/'.preg_quote($cloud, '~').'/image/upload/v\d+/';
            $suffix = $disk === 'local' ? '' : '\.[a-z0-9]+';
            if (preg_match('~\A'.$prefix.'('.$folder.'/[a-zA-Z0-9]{32})'.$suffix.'\z~', $image, $parts)) {
                self::cloud()->uploadApi()->destroy($parts[1], ['type' => $disk === 'local' ? 'authenticated' : 'upload']);
            } elseif (str_starts_with($image, $directory.'/') && ! str_contains($image, '..')) {
                Storage::disk($disk)->delete($image);
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private static function cloud(): Cloudinary
    {
        return new Cloudinary(config('cloudinary.cloud_url'));
    }
}
