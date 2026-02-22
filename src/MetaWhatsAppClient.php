<?php

namespace AdvHub\MetaWhatsApp;

use AdvHub\MetaWhatsApp\Exceptions\MetaWhatsAppException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MetaWhatsAppClient
{
    /**
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    public function send(array $payload)
    {
        $response = $this->request('messages', $payload);
        return $this->normalizeResponse($response);
    }

    /**
     * @return array<string,mixed>
     */
    public function sendText($number, $text, array $extra = [])
    {
        $payload = array_merge([
            'messaging_product' => 'whatsapp',
            'to' => $this->normalizeNumber($number),
            'type' => 'text',
            'text' => ['body' => (string) $text],
        ], $extra);

        return $this->send($payload);
    }

    /**
     * @return array<string,mixed>
     */
    public function sendImage($number, $imageUrl, $caption = null, array $extra = [])
    {
        $image = ['link' => (string) $imageUrl];
        if ($caption !== null && $caption !== '') {
            $image['caption'] = (string) $caption;
        }

        $payload = array_merge([
            'messaging_product' => 'whatsapp',
            'to' => $this->normalizeNumber($number),
            'type' => 'image',
            'image' => $image,
        ], $extra);

        return $this->send($payload);
    }

    /**
     * @return array<string,mixed>
     */
    public function sendDocument($number, $documentUrl, $filename = null, $caption = null, array $extra = [])
    {
        $document = ['link' => (string) $documentUrl];
        if ($filename !== null && $filename !== '') {
            $document['filename'] = (string) $filename;
        }
        if ($caption !== null && $caption !== '') {
            $document['caption'] = (string) $caption;
        }

        $payload = array_merge([
            'messaging_product' => 'whatsapp',
            'to' => $this->normalizeNumber($number),
            'type' => 'document',
            'document' => $document,
        ], $extra);

        return $this->send($payload);
    }

    /**
     * @param array<int,mixed> $components
     * @return array<string,mixed>
     */
    public function sendTemplate($number, $templateName, $languageCode = 'pt_BR', array $components = [], array $extra = [])
    {
        $template = [
            'name' => (string) $templateName,
            'language' => ['code' => (string) $languageCode],
        ];

        if (!empty($components)) {
            $template['components'] = $components;
        }

        $payload = array_merge([
            'messaging_product' => 'whatsapp',
            'to' => $this->normalizeNumber($number),
            'type' => 'template',
            'template' => $template,
        ], $extra);

        return $this->send($payload);
    }

    /**
     * @return array<string,mixed>
     */
    public function markAsRead($messageId)
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => (string) $messageId,
        ];

        return $this->send($payload);
    }

    /**
     * @param array<string,mixed> $payload
     */
    private function request($endpoint, array $payload)
    {
        $token = (string) config('meta-whatsapp.access_token');
        $timeout = (int) config('meta-whatsapp.timeout', 15);

        if ($token === '') {
            throw new MetaWhatsAppException('META_WA_ACCESS_TOKEN não configurado.');
        }

        return Http::withToken($token)
            ->acceptJson()
            ->timeout($timeout)
            ->post($this->buildEndpointUrl($endpoint), $payload);
    }

    /**
     * @return array<string,mixed>
     */
    private function normalizeResponse(Response $response)
    {
        $body = $response->json();
        if (!is_array($body)) {
            $body = ['raw' => $response->body()];
        }

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'body' => $body,
        ];
    }

    private function buildEndpointUrl($endpoint)
    {
        $baseUrl = rtrim((string) config('meta-whatsapp.base_url', 'https://graph.facebook.com'), '/');
        $version = trim((string) config('meta-whatsapp.graph_version', 'v23.0'), '/');
        $phoneNumberId = trim((string) config('meta-whatsapp.phone_number_id'), '/');

        if ($phoneNumberId === '') {
            throw new MetaWhatsAppException('META_WA_PHONE_NUMBER_ID não configurado.');
        }

        return "{$baseUrl}/{$version}/{$phoneNumberId}/{$endpoint}";
    }

    private function normalizeNumber($number)
    {
        $digits = preg_replace('/\D+/', '', (string) $number);
        if ($digits === null || $digits === '') {
            return '';
        }

        $countryCode = preg_replace('/\D+/', '', (string) config('meta-whatsapp.country_code', '55'));
        if ($countryCode !== '' && !Str::startsWith($digits, $countryCode)) {
            $digits = $countryCode . $digits;
        }

        return $digits;
    }
}
