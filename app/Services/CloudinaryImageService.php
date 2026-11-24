<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class CloudinaryImageService
{
    /** @return array{imagem_url: string, imagem_public_id: string} */
    public function upload(UploadedFile $file, string $folder): array
    {
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if (! $cloudName || ! $apiKey || ! $apiSecret) {
            throw new RuntimeException('Configure CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY e CLOUDINARY_API_SECRET no ficheiro .env.');
        }

        $parameters = [
            'folder' => $folder,
            'public_id' => Str::uuid()->toString(),
            'timestamp' => time(),
        ];

        try {
            $response = Http::timeout(60)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                    ...$parameters,
                    'api_key' => $apiKey,
                    'signature' => $this->signature($parameters, $apiSecret),
                ]);
        } catch (ConnectionException) {
            throw new RuntimeException('Não foi possível contactar o Cloudinary. Verifique a ligação à internet e tente novamente.');
        }

        if (! $response->successful()) {
            Log::warning('Cloudinary rejeitou o upload de uma imagem.', ['status' => $response->status()]);
            throw new RuntimeException('O Cloudinary não aceitou a imagem. Confirme as credenciais e tente novamente.');
        }

        $asset = $response->json();

        if (empty($asset['secure_url']) || empty($asset['public_id'])) {
            throw new RuntimeException('O Cloudinary não devolveu os dados da imagem. Tente novamente.');
        }

        return [
            'imagem_url' => $asset['secure_url'],
            'imagem_public_id' => $asset['public_id'],
        ];
    }

    public function delete(?string $publicId): void
    {
        if (! $publicId) {
            return;
        }

        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if (! $cloudName || ! $apiKey || ! $apiSecret) {
            Log::warning('Não foi possível eliminar uma imagem do Cloudinary: faltam credenciais.');

            return;
        }

        $parameters = ['public_id' => $publicId, 'timestamp' => time()];

        try {
            $response = Http::timeout(20)->asForm()->post(
                "https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy",
                [
                    ...$parameters,
                    'api_key' => $apiKey,
                    'signature' => $this->signature($parameters, $apiSecret),
                ],
            );
        } catch (ConnectionException) {
            Log::warning('Não foi possível contactar o Cloudinary para eliminar uma imagem.', ['public_id' => $publicId]);

            return;
        }

        if (! $response->successful() || $response->json('result') !== 'ok') {
            Log::warning('O Cloudinary não confirmou a eliminação de uma imagem.', [
                'public_id' => $publicId,
                'status' => $response->status(),
            ]);
        }
    }

    private function signature(array $parameters, string $apiSecret): string
    {
        ksort($parameters);

        $toSign = collect($parameters)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');

        return sha1($toSign.$apiSecret);
    }
}
