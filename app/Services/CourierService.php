<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CourierService
{
   public function createSteadfastParcel($order)
   {
      $response = Http::withHeaders([
         'API-KEY' => env('STEEDFAST_API_KEY'), // Confirm correct header name!
         // If Secret-Key is also required, add it here
         // 'SECRET-KEY' => env('STEADFAST_SECRET_KEY'),
      ])->post(env('STEADFAST_API_URL') . '/create-order', [
         'invoice'            => $order->invoiceID,
         'recipient_name'     => $order->customers->customer_name,
         'recipient_phone'    => $order->customers->customer_phone,
         'recipient_address'  => $order->customers->customer_address,
         'cash_collection'    => (float) $order->total,
         'parcel_weight'      => 1,
         'delivery_area'      => $order->customers->district ?? 'Dhaka', // Make dynamic
         'product_detail'     => 'Clothing', // Required by most courier APIs
         'note'               => 'Handle with care',
      ]);

      if ($response->successful()) {
         return $response->json();
      }

      // Log error with status and message
      logger()->error('Steadfast API error', [
         'status' => $response->status(),
         'body'   => $response->body()
      ]);

      throw new \Exception("Courier API Error: HTTP " . $response->status() . " - " . $response->body());
   }
}