<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    public function homePage(){
        $students = [];
        $title = "landing page";
        return view("students.list.welcome", compact("students", "title"));
    }

    public function login(){
        return view("students.login");
    }

    public function register(){
        return view("students.register");
    }

    public function index($name) {
        return "hello from controller" .$name;
    }

    public function getData() {
        return view("home");
    }
}
