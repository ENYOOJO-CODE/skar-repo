<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   function jobs(){
    $jobs = [
        'job' => 'content creator',
        'description1' => 'Create and share engaging content on social media platforms to build a strong online presence and connect with your audience.',
    ];
    return view('users', compact('jobs'));

   }

   function handleRegister(Request $request){
    return $request->all();
   }
}
