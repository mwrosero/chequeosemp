<?php

namespace App\Models;

use Illuminate\Support\Facades\Session;
use Throwable;

class Veris
{
    public const BASE_URL = 'https://chequeosempapp.veris.com.ec/ism/resources';
    public const LOGIN_URL = 'https://virtual.veris.com.ec/MaruriWsrest';
    public const LOGIN_REGRESO = 'https://virtual.veris.com.ec/Verisrest/v1';

    /**
     * call
     * ----------------------------------------------
     * Abstracción de las peticiones CURL hacia el
     * servidor de Veris.
     * ----------------------------------------------
     */
    public static function call(array $config)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $config['endpoint']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 180);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Solo para pruebas en entorno local si falla la cadena de certificados SSL
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        // METHOD
        if ($config['method'] === 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
        } elseif ($config['method'] === 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $config['method']);
        }

        // AUTH
        if (isset($config['token']) && !isset($config['data'])) {
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $config['token'],
            ]);
        }

        // POST DATA
        if (isset($config['data']) && $config['method'] === 'POST') {
            $dataSerialized = json_encode($config['data']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataSerialized);

            $header = [
                'Content-Type: application/json',
                'Content-Length: ' . strlen((string) $dataSerialized),
            ];
            if (isset($config['token'])) {
                $header[] = 'Authorization: Bearer ' . $config['token'];
            }

            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        }

        // LOGIN
        if (isset($config['username']) && isset($config['password'])) {
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, $config['username'] . ':' . $config['password']);
        }

        // API CALL
        try {
            $result = curl_exec($ch);
            $errno = curl_errno($ch);
            $error = curl_error($ch);
            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($result === false) {
                return (object) [
                    'error'       => true,
                    'curl_errno'  => $errno,
                    'curl_error'  => $error,
                    'status_code' => $statusCode,
                ];
            }
        } catch (Throwable $e) {
            return (object) [
                'error'   => true,
                'message' => $e->getMessage(),
            ];
        }

        if (is_string($result)) {
            $decoded = json_decode($result);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }

            return (object) [
                'error'       => true,
                'raw_body'    => $result,
                'status_code' => $statusCode ?? null,
            ];
        }

        return $result;
    }

    /**
     * getToken
     * ----------------------------------------------
     * Petición al webservice de Veris para obtener el token
     * de acceso para las peticiones CURL.
     * ----------------------------------------------
     */
    public static function getToken()
    {
        $cachedToken = Session::get('accessToken');
        if (!empty($cachedToken)) {
            // return $cachedToken;
        }

        $username = 'usuario';
        $password = 'contrasena';
        $method = '/seguridades/obtenerToken?usuario=usuario&contrasena=contrasena&fechaInicio=10/01/2019&fechaFin=11/02/2026';

        $result = self::call([
            'endpoint' => self::BASE_URL . $method,
            'method'   => 'GET',
            'username' => $username,
            'password' => $password,
        ]);

        if (!is_object($result) || !empty($result->error)) {
            return $result;
        }

        $token = $result->token ?? null;

        if ($token !== null) {
            session(['accessToken' => $token]);
        }

        return $token;
    }
}