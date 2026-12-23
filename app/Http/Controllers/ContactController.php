<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contents\SEO;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
    public function index(){
        $seoContent = SEO::getContent(SEO::PAGES['CONTACT']);
        return view('pages.contact', compact('seoContent'));
    }

    public function store (Request $request) {
        $data = $request ->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'office' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

    ContactMessage::create($data);
    rescue(function () use ($data) {
            $body = "Nama: {$data['name']}\nEmail: {$data['email']}\n"
                  . "Telepon: {$data['phone']}\nPerusahaan: {$data['office']}\n\n"
                  . $data['message'];

            Mail::raw($body, function ($mail) use ($data) {
                $mail->to('office@galaxytraco.com')
                     ->replyTo($data['email'], $data['name'])
                     ->subject('Pesan baru dari website');
            });
        });

        return back()->with('success', __('messages.contact_success'));
    }    
    }
    


