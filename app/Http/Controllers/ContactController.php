<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;


class ContactController extends Controller
{
    public function send(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $ownerEmail = config('mail.from.address');

    Mail::send('emails.contact', ['data' => $request->all()], function ($message) use ($request, $ownerEmail) {
        $message->to($ownerEmail)
                ->subject($request->subject)
                ->replyTo($request->email, $request->name);
    });

    return response()->json(['message' => 'Your message has been sent successfully!']);
}
}
