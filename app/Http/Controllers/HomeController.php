<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Client;

class HomeController extends Controller
{
    //
    public function index(){

$services = Service::all(); 
$blog = Blog::all(); 
$clients = Client::all(); 
        return view('index', compact('services','blog','clients')); 
 
   
    }
}
