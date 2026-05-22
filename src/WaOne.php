<?php

namespace Esoftdream\WaOne;

use Exception;

class WaOne
{
    /**
     * @var string The base URL for the WaOne API.
     */
    protected $url;

    /**
     * @var string The API token for authentication.
     */
    protected $token;

    /**
     * @var string The SessionKey from WAONE GO
     */
    protected $sessionKey;

    /**
     * WaOne constructor.
     *
     * @param string $url   The base URL for the WaOne API.
     * @param string $token The API token for authentication.
     */
    public function __construct(string $url, string $token, string $sessionKey)
    {
        $this->url = $url;
        $this->token = $token;
        $this->sessionKey = $sessionKey;
    }

    /**
     * Sends a message to a receiver via the WaOne API.
     *
     * @param string $message  The message content to be sent.
     * @param string $receiver The phone number of the receiver.
     *
     * @return string The response from the WaOne API.
     *
     * @throws Exception If there is a cURL error during the request.
     */
    public function send(string $message, string $receiver): string
    {
        $request_data = [
            'session_key' => $this->sessionKey,
            'phone'       => $receiver,
            'message'     => $message,
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $this->url . '/api/message/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($request_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . $this->token,
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            // Handle cURL error
            throw new Exception("cURL Error #:" . $err);
        } else {
            // Return the response from the API
            return $response;
        }
    }
}
