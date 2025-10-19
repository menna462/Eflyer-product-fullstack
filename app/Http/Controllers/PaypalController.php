<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalController extends Controller
{
    public function paypal(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('success'),
                "cancel_url" => route('cancel')
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->price
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    session()->put('product_name', $request->product_name);
                    session()->put('quantity', $request->quantity);
                    return redirect()->away($link['href']);
                }
            }
        } else {
            return redirect()->route('cancel')->with('error', 'حدث خطأ أثناء إنشاء الطلب.');
        }
    }

    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $orderId = $request->query('token');
        $response = $provider->capturePaymentOrder($orderId);

        // أضف هذا السطر لمراجعة الاستجابة
        \Log::info('PayPal Response:', $response);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            // تحقق من وجود بيانات الجلسة
            $productName = session()->pull('product_name');
            $quantity = session()->pull('quantity');

            // تحقق من وجود بيانات الدفع
            $amountInfo = $response['purchase_units'][0]['payments']['captures'][0]['amount'] ?? null;
            $payerEmail = $response['payer']['email_address'] ?? '';

            if ($amountInfo && $productName && $quantity) {
                Payment::create([
                    'product_name' => $productName,
                    'quantity' => $quantity,
                    'order_id' => $response['id'],
                    'payer_email' => $payerEmail,
                    'amount' => $amountInfo['value'],
                    'currency' => $amountInfo['currency_code'],
                ]);
                return "تم الدفع بنجاح!";
            } else {
                return "بيانات الدفع غير مكتملة.";
            }
        } else {
            return "فشل في إتمام عملية الدفع.";
        }
    }

    public function cancel()
    {
        return "تم إلغاء عملية الدفع.";
    }
}
