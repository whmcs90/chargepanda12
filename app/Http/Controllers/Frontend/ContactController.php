<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        ch_verify_recaptcha();

        if ($request->filled('website')) {
            throw ValidationException::withMessages([
                'message' => [__('Unable to send message. Please try again later.')],
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'g-recaptcha-response' => ['nullable', 'string'],
            'recaptcha_action' => ['nullable', 'string'],
        ]);

        $recipient = env('CONTACT_MAIL_TO') ?: config('mail.from.address');

        if (empty($recipient)) {
            throw ValidationException::withMessages([
                'message' => [__('Contact email is not configured.')],
            ]);
        }

        Mail::send('emails.contact-popup', ['data' => $data], function ($message) use ($data, $recipient) {
            $message->to($recipient)
                ->replyTo($data['email'], $data['name'])
                ->subject('[Contact] ' . $data['subject']);
        });

        return response()->json([
            'success' => true,
            'message' => __('Your message has been sent successfully.'),
        ]);
    }
}
