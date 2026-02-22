<?php

namespace AdvHub\MetaWhatsApp\Support;

use Illuminate\Http\Request;

class WebhookVerifier
{
    /**
     * Retorna o challenge quando a verificação é válida.
     */
    public function verifyChallenge(Request $request)
    {
        $mode = (string) $request->query('hub_mode', $request->query('hub.mode', ''));
        $token = (string) $request->query('hub_verify_token', $request->query('hub.verify_token', ''));
        $challenge = (string) $request->query('hub_challenge', $request->query('hub.challenge', ''));

        if ($mode !== 'subscribe') {
            return null;
        }

        $verifyToken = (string) config('meta-whatsapp.verify_token', '');
        if ($verifyToken === '' || $token !== $verifyToken) {
            return null;
        }

        return $challenge;
    }

    /**
     * Valida assinatura x-hub-signature-256 (opcional, recomendado).
     */
    public function hasValidSignature(Request $request)
    {
        $appSecret = (string) config('meta-whatsapp.app_secret', '');
        if ($appSecret === '') {
            return true;
        }

        $signature = (string) $request->header('X-Hub-Signature-256', '');
        if ($signature === '' || strpos($signature, 'sha256=') !== 0) {
            return false;
        }

        $provided = substr($signature, 7);
        $expected = hash_hmac('sha256', $request->getContent(), $appSecret);

        return hash_equals($expected, $provided);
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<int,array<string,mixed>>
     */
    public function extractStatuses(array $payload)
    {
        $statuses = [];

        if (empty($payload['entry']) || !is_array($payload['entry'])) {
            return $statuses;
        }

        foreach ($payload['entry'] as $entry) {
            if (!isset($entry['changes']) || !is_array($entry['changes'])) {
                continue;
            }

            foreach ($entry['changes'] as $change) {
                $value = isset($change['value']) && is_array($change['value']) ? $change['value'] : [];
                if (!isset($value['statuses']) || !is_array($value['statuses'])) {
                    continue;
                }

                foreach ($value['statuses'] as $status) {
                    if (is_array($status)) {
                        $statuses[] = $status;
                    }
                }
            }
        }

        return $statuses;
    }
}
