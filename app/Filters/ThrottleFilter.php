<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ThrottleFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $throttler = Services::throttler();

        // Parameter 1: batas request (default 60 jika tidak didefinisikan di routes)
        // Parameter 2: rentang waktu dalam detik (default 60 detik / 1 menit)
        $limit = isset($arguments[0]) ? (int) $arguments[0] : 60;
        $seconds = isset($arguments[1]) ? (int) $arguments[1] : 60;

        // Membatasi berdasarkan IP Address agar adil per user/perangkat.
        // Gunakan key yang aman untuk cache karena IPv6 seperti "::1" mengandung ":".
        $ipAddress = (string) $request->getIPAddress();
        $throttleKey = 'throttle_' . md5($ipAddress !== '' ? $ipAddress : 'unknown');

        // Check the throttle
        if ($throttler->check($throttleKey, $limit, $seconds) === false) {
            $response = Services::response();

            // Jika ini request AJAX (seperti upload file/API)
            if ($request->hasHeader('X-Requested-With') && strtolower($request->getHeaderLine('X-Requested-With')) === 'xmlhttprequest' || $request->hasHeader('Content-Type') && strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false) {
                return $response->setJSON([
                    'status'  => 'error',
                    'message' => 'Terlalu banyak request. Silakan tunggu beberapa saat lagi sebelum mencoba kembali.'
                ])->setStatusCode(429);
            }

            // Jika request normal (submit form biasa)
            return $response->setBody(view('errors/html/error_429', [
                'message' => 'Terlalu banyak permintaan (Too Many Requests). Sistem membatasi unggahan untuk menjaga stabilitas server. Silakan tunggu 1 menit lalu coba lagi.'
            ]))->setStatusCode(429);
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
