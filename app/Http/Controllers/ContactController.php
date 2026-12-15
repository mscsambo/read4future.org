<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController
{
    public function store(Request $request): RedirectResponse
    {
        $recipient = config('foundation.contact_email');
        abort_unless(config('foundation.contact_form_enabled') && $recipient, 503);

        $fields = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'subject' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $body = "From: {$fields['name']} <{$fields['email']}>\n\n{$fields['message']}";
        $contactPage = route('contact').'#message';

        try {
            Mail::raw($body, function (Message $message) use ($recipient, $fields): void {
                $message->to($recipient)
                    ->replyTo($fields['email'])
                    ->subject(config('foundation.name_en').' website: '.$fields['subject']);
            });
        } catch (TransportExceptionInterface) {
            return redirect()->to($contactPage)
                ->withInput()
                ->withErrors(['delivery' => 'We could not send your message. Please try again or use the email address above.']);
        }

        return redirect()->to($contactPage)->with('contact_status', 'Thank you. Your message was sent.');
    }
}
