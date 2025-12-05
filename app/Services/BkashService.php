namespace App\Services;

use Illuminate\Support\Facades\Http;

class BkashService
{
    protected $token;

    public function __construct()
    {
        $this->token = $this->getToken();
    }

    private function getToken()
    {
        $response = Http::withHeaders([
            'username' => env('BKASH_USERNAME'),
            'password' => env('BKASH_PASSWORD'),
        ])->post(env('BKASH_BASE_URL') . '/tokenized/checkout/token/grant', [
            'app_key' => env('BKASH_APP_KEY'),
            'app_secret' => env('BKASH_APP_SECRET'),
        ]);

        return $response['id_token'] ?? null;
    }

    public function createPayment($amount, $invoice)
    {
        $response = Http::withToken($this->token)->post(env('BKASH_BASE_URL') . '/tokenized/checkout/create', [
            'mode' => '0011',
            'amount' => number_format($amount, 2, '.', ''),
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $invoice,
            'callbackURL' => env('BKASH_CALLBACK_URL'),
        ]);

        return $response->json();
    }

    public function executePayment($paymentID)
    {
        return Http::withToken($this->token)->post(env('BKASH_BASE_URL') . "/tokenized/checkout/execute/$paymentID")->json();
    }

    public function queryPayment($paymentID)
    {
        return Http::withToken($this->token)->get(env('BKASH_BASE_URL') . "/tokenized/checkout/payment/status/$paymentID")->json();
    }
}
