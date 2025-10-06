<?php

namespace App\Http\Controllers;

use App\Models\{Payment, Order};
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'       => ['required','integer','exists:orders,id'],
            'amount'         => ['required','numeric','min:0'],
            'method'         => ['required','string','max:50'],
            'status'         => ['required','string','in:pending,succeeded,failed,refunded'],
            'transaction_id' => ['nullable','string','max:255'],
            'meta'           => ['nullable','array'],
        ]);

        $payment = Payment::create($data);

        // Mark order as paid if succeeded and amount >= total
        $order = Order::find($data['order_id']);
        if ($payment->status === 'succeeded' && $payment->amount >= $order->total) {
            $order->update(['payment_status' => 'paid', 'status' => 'paid']);
        }

        return new PaymentResource($payment);
    }
}
