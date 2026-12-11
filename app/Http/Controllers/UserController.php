<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Contact;

class UserController extends Controller
{
    public function index(){
        return view('index');
    }
    public function about(){
        return view('about');
    }
    public function contact(){
        return view('contact');
    }
    public function jobs(){
        return view('jobs');
    }
    public function login(){
        return view('login');
    }
    public function register(){
        return view('register');
    }
    public function companies(){
        return view('companies');
    }

    public function postRegister(Request $req){
        $req->validate([
            'name'=>'required',
            'email'=>'required|email',
            'mobile'=>'required',
            'password'=>'required|min:5|max:8',
            'confirm_password'=>'required|same:password',
            'aggrement'=>'required'
        ]);
        $user = new User;
        $user->name = $req->name;
        $user->email = $req->email;
        $user->mobile = $req->mobile;
        $user->password = $req->password;
        $user->save();
        // return back()->with(['success'=>'User Created successfully']);
        return back()->withSuccess('User created successfully');
    }

    public function postContact(Request $req){
        $req->validate([
            'name'=>'required',
            'email'=>'required|email',
            'mobile'=>'required',
            'subject'=>'required',
            'message'=>'required'
        ]);
        $contact = new Contact;
        $contact->name = $req->name;
        $contact->email = $req->email;
        $contact->mobile = $req->mobile;
        $contact->subject = $req->subject;
        $contact->message = $req->message;
        $contact->save();
        return back()->withSuccess('Your question send successfully,administrator response you soon!');
    }

}
