<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(){
        return view('contact.form');
    }
    public function store(Request $request){
        $validated = $request->validate([
            'name'=> 'required|string|max:100',
            'email'=> 'required|email',
            'message'=> 'required|string',
        ]);

        return view('contact.result', compact('validated'));
    }
}
