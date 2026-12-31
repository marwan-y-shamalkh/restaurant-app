<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        $phone = '0599-000-000';
        $email = 'info@sidra.test';
        $address = 'شارع المدرسة، بجانب الدوار';

        return view('pages.contact', compact('phone', 'email', 'address'));
    }
}
