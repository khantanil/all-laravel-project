<?php

namespace App\Http\Controllers;

use App\Mail\welcomeemail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function sendmail(){
        $toEmail = 'elbert.howell@ethereal.email';
        $subject = 'Test Email';
        $message = 'This is a test email sent from Laravel application.';
        $product = [
            'name' => 'Sample Product',
            'price' => 29.99,   
        ];

        Mail::to($toEmail)->send(new welcomeemail($message,$subject,$product));

        return response()->json(['message' => 'Email sent successfully!']);
    }

    
}
