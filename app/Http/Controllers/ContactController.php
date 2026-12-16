<?php
namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field; humans never see it.
        if ($request->filled('website')) {
            return redirect()->route('home')->with('toast', 'Thank you! Your message has been sent.');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ]);
        ContactMessage::create($data + ['ip_address' => $request->ip()]);
        return redirect()->route('home')->withFragment('contact')
            ->with('toast', 'Thank you, ' . $data['name'] . '! Your message has been sent. Alex will reply soon.');
    }
}
