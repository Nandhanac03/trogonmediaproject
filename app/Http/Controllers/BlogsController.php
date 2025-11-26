<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Client;

class BlogsController extends Controller
{
    //
    public function index(){

$services = Service::all(); 
$blog = Blog::all(); 
        return view('blogs', compact('services','blog')); 
 
   
    }


public function details($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();
    return view('blog-details', compact('blog'));
}

}