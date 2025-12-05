<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Http;


class SteadfastCourierService
{
  protected $baseUrl = 'https://sandbox.steadfast.com.bd/api/v1';
  protected $apiKey;
  protected $secretKey;

  public function __construct($apiKey, $secretKey)
  {
    $this->apiKey = $apiKey;
    $this->secretKey = $secretKey;
  }


  // public function createOrder($invoice, $recipientName, $recipientPhone, $recipientAddress, $codAmount, $note = null)
  // {
  //   $payload = [
  //     'invoice' => $invoice,
  //     'recipient_name' => $recipientName,
  //     'recipient_phone' => $recipientPhone,
  //     'recipient_address' => $recipientAddress,
  //     'cod_amount' => (int) $codAmount,
  //   ];

  //   if ($note !== null) {
  //     $payload['note'] = $note;
  //   }

  //   $response = Http::withHeaders([
  //     'Api-Key' => $this->apiKey,
  //     'Secret-Key' => $this->secretKey,
  //     'Content-Type' => 'application/json',
  //   ])->post($this->baseUrl . '/create_order', $payload);

  //   if ($response->successful()) {
  //     return $response->json();
  //   } else {
  //     // Log or handle the error as you need
  //     return [
  //       'error' => $response->body(),
  //       'status' => $response->status(),
  //     ];
  //   }
  // }


  public function createOrder($invoice, $recipientName, $recipientPhone, $recipientAddress, $codAmount, $note = null)
  {
    $client = new \GuzzleHttp\Client();

    $payload = [
      'invoice' => $invoice,
      'recipient_name' => $recipientName,
      'recipient_phone' => $recipientPhone,
      'recipient_address' => $recipientAddress,
      'cod_amount' => (int) $codAmount,
      'collectable_amount' => (int) $codAmount,  // usually same as cod_amount
      'product_detail' => 'Sample product details',
      'recipient_city' => 'YourCity',             // replace with actual city
      'recipient_zone' => 'YourZone',             // replace with actual zone
      'note' => $note ?? 'Handle with care',
    ];

    try {
      $response = $client->post($this->baseUrl . '/create_order', [
        'headers' => [
          'Api-Key' => $this->apiKey,
          'Secret-Key' => $this->secretKey,
          'Content-Type' => 'application/json',
          'Accept' => 'application/json',
        ],
        'json' => $payload,
        'debug' => false,
      ]);

      return json_decode($response->getBody(), true);
    } catch (\GuzzleHttp\Exception\RequestException $e) {
      if ($e->hasResponse()) {
        $errorBody = $e->getResponse()->getBody()->getContents();
        error_log("Courier API error: " . $errorBody);
        return ['error' => $errorBody];
      }
      throw $e;
    }
  }
}


  // public function createOrder($invoice, $recipientName, $recipientPhone, $recipientAddress, $codAmount, $note = null)
  // {
  //   $client = new Client();

  //   try {
  //     $response = $client->post($this->baseUrl . '/create_order', [
  //       'headers' => [
  //         'Api-Key' => $this->apiKey,
  //         'Secret-Key' => $this->secretKey,
  //         'Content-Type' => 'application/json',
  //         'Accept' => 'application/json',
  //       ],
  //       'json' => [
  //         'invoice' => $invoice,
  //         'recipient_name' => $recipientName,
  //         'recipient_phone' => $recipientPhone,
  //         'recipient_address' => $recipientAddress,
  //         'cod_amount' => $codAmount,
  //         'note' => $note ?? 'Handle with care'
  //       ],
  //       'allow_redirects' => false,
  //       'verify' => false, // only disable SSL verification for localhost
  //     ]);

  //     $statusCode = $response->getStatusCode();
  //     $location = $response->getHeaderLine('Location');

  //     if ($statusCode == 302) {
  //       error_log("🚨 Redirected to: " . $location);
  //       return [
  //         'error' => 'Got redirected to: ' . $location,
  //         'status' => 302
  //       ];
  //     }

  //     return json_decode($response->getBody(), true);
  //   } catch (RequestException $e) {
  //     $status = $e->hasResponse() ? $e->getResponse()->getStatusCode() : 'N/A';
  //     $errorBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No response body';

  //     error_log("Steadfast API Error [{$status}]: " . $errorBody);

  //     return [
  //       'error' => $errorBody,
  //       'status' => $status
  //     ];
  //   }
  // }
//}