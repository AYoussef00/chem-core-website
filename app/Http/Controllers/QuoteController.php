<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class QuoteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'product' => ['required', 'string', 'max:160'],
            'quantity' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'يرجى إدخال الاسم.',
            'company.required' => 'يرجى إدخال اسم الشركة.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'product.required' => 'يرجى تحديد المنتج المطلوب.',
        ]);

        try {
            QuoteRequest::create($data);
        } catch (Throwable $e) {
            Log::warning('Quote request saved to log only (database unavailable).', $data + [
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'تم استلام طلبك بنجاح. سيتواصل معك فريقنا خلال 24 ساعة عمل.');
    }
}
