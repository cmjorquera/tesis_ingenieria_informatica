<?php

declare(strict_types=1);

class SiaeApiService
{
    public function get(string $endpoint, array $queryParams = []): array
    {
        $url = rtrim(SIAE_API_URL, '/') . '/' . ltrim($endpoint, '/');

        if (!empty($queryParams)) {
            $url .= '?' . http_build_query($queryParams);
        }

        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => SIAE_TIMEOUT,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Authorization: Bearer ' . SIAE_API_TOKEN,
            ],
        ]);

        $rawResponse = curl_exec($curl);
        $curlError = curl_error($curl);
        $curlErrorNumber = curl_errno($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($curlErrorNumber !== 0) {
            return [
                'ok' => false,
                'codigo' => 0,
                'mensaje' => 'Error cURL: ' . $curlError,
                'data' => [],
            ];
        }

        $decodedResponse = json_decode((string) $rawResponse, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $decodedResponse = [
                'raw' => $rawResponse,
            ];
        }

        $ok = $httpCode >= 200 && $httpCode < 300;
        $message = $ok ? 'Consulta realizada correctamente.' : 'La API devolvio un error.';

        return [
            'ok' => $ok,
            'codigo' => $httpCode,
            'mensaje' => $message,
            'data' => $decodedResponse ?: [],
        ];
    }
}
