<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __construct(protected SettingService $settings)
    {
    }

    public function index()
    {
        return view('front.contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $adminEmail = $this->settings->get('admin_email', 'admin@anabiyacollections.com');
        Mail::to($adminEmail)->send(new ContactFormMail($validated));

        return redirect()->back()->with('success', 'Your message has been sent successfully. We will get back to you soon.');
    }
}
