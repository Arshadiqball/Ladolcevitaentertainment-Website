<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class NodeApiService
{
    protected $client;
    protected $headers;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('services.node_api.base_url'),
            'timeout'  => 15,
        ]);

        $this->headers = config('services.node_api.headers');
    }

    public function post($endpoint, array $data = [], $token = null)
    {
        try {
            $token = $token ?? session('node_token');
            $options = [
                'headers' => $this->prepareHeaders($token),
                'form_params' => $data,
            ];

            $response = $this->client->post($endpoint, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error('NodeApiService POST Error: ' . $e->getMessage());
            return ['ResponseCode' => 0, 'ResponseMsg' => 'API request failed'];
        }
    }

    public function get($endpoint, $token = null)
    {
        $token = $token ?? session('node_token');
        try {
            $options = ['headers' => $this->prepareHeaders($token)];
            $response = $this->client->get($endpoint, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error('NodeApiService GET Error: ' . $e->getMessage());
            return ['ResponseCode' => 0, 'ResponseMsg' => 'API request failed'];
        }
    }

    protected function prepareHeaders($token = null)
    {
        $headers = array_merge($this->headers, [
            'Accept' => 'application/json',
            'versioncode' => '3'
        ]);

        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        return $headers;
    }
}
