<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Minimal, dependency-free Cloudinary uploader. Credentials come from the
 * standard CLOUDINARY_URL env var (cloudinary://<api_key>:<api_secret>@<cloud>).
 */
class CloudinaryUploader
{
    private string $cloudName;

    private string $apiKey;

    private string $apiSecret;

    public function __construct()
    {
        $url = (string) config('services.cloudinary.url');

        if (! preg_match('#^cloudinary://([^:]+):([^@]+)@(.+)$#', $url, $m)) {
            throw new RuntimeException('CLOUDINARY_URL is missing or malformed.');
        }

        [, $this->apiKey, $this->apiSecret, $this->cloudName] = $m;
    }

    /**
     * Upload a file and return its https delivery URL.
     */
    public function upload(UploadedFile $file, string $folder = ''): string
    {
        $params = array_filter([
            'folder' => $folder,
            'timestamp' => (string) time(),
        ]);

        $params['signature'] = $this->sign($params);
        $params['api_key'] = $this->apiKey;

        $response = Http::asMultipart()
            ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post("https://api.cloudinary.com/v1_1/{$this->cloudName}/auto/upload", $params);

        if ($response->failed()) {
            throw new RuntimeException('Cloudinary upload failed: '.$response->json('error.message', $response->body()));
        }

        return $response->json('secure_url');
    }

    /**
     * Best-effort delete of a previously uploaded asset, given its delivery URL.
     */
    public function deleteByUrl(?string $url): void
    {
        $publicId = $this->publicIdFromUrl($url);

        if (! $publicId) {
            return;
        }

        $params = ['public_id' => $publicId, 'timestamp' => (string) time()];
        $params['signature'] = $this->sign($params);
        $params['api_key'] = $this->apiKey;

        Http::asForm()->post("https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy", $params);
    }

    /**
     * Pull the public_id (folder + name, no version, no extension) out of a
     * Cloudinary delivery URL. Returns null for anything that isn't one.
     */
    public function publicIdFromUrl(?string $url): ?string
    {
        if (! $url || ! str_contains($url, 'res.cloudinary.com')) {
            return null;
        }

        if (! preg_match('#/(?:image|raw|video)/upload/(?:v\d+/)?(.+)$#', $url, $m)) {
            return null;
        }

        return preg_replace('/\.[a-zA-Z0-9]+$/', '', $m[1]);
    }

    private function sign(array $params): string
    {
        ksort($params);

        $canonical = implode('&', array_map(
            fn ($value, $key) => "{$key}={$value}",
            $params,
            array_keys($params),
        ));

        return sha1($canonical.$this->apiSecret);
    }
}
