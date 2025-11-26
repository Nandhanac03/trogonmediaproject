<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

    use Illuminate\Support\Str;


class BlogController extends Controller
{
    //
     public function index(Request $request)
{
    $blog = Blog::all();

   

    return view('blog.index', compact('blog'));
}


public function editPanel($id)
{
   
    $blog = Blog::find($id);

    return view('blog.edit', compact('blog'));
}


    // Admin – Add form
    public function create()
    {
        return view('blog.create');
    }

    // Admin – Store product


public function store(Request $request)
{
  
    $request->validate([
        'name' => 'required|string|max:255',
        'descr' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Create slug from name
    $slug = Str::slug($request->name);

    // Upload image if exists
    $imageName = null;

    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/blog'), $imageName);
    }

    // Save data to DB
    Blog::create([
        'name'        => $request->name,
        'descr' => $request->descr,
        'slug'        => $slug,
        'image'       => $imageName,
    ]);

    return redirect()->route('blog.index')
                     ->with('success', 'Service created successfully!');
}


    // Admin – Edit form
    public function edit($id)
    {

       
    $blog = Blog::find($id);

 
        return view('blog.edit', compact('blog'));
    }



public function update(Request $request, $id)
{
    $service = Blog::findOrFail($id);

    // Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'descr' => 'required|string',
        'slug' => 'nullable|string|max:255',
        
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

   
    $slug = $request->slug ?? Str::slug($request->name);

  
  if ($request->hasFile('image')) {

    // Delete old image
    if ($service->image && file_exists(public_path('uploads/blog/'.$service->image))) {
        unlink(public_path('uploads/blog/'.$service->image));
    }

    // Upload new image
    $imageName = time().'.'.$request->image->extension();

    // Correct folder: uploads/blog/
    $request->image->move(public_path('uploads/blog'), $imageName);

    $service->image = $imageName;
}


    // Update other fields
    $service->name = $request->name;
    $service->descr = $request->descr;
    $service->slug = $slug;
   

    $service->save();

    return redirect()->route('blog.index')->with('success', 'Service updated successfully!');
}


    // Admin – Delete
   public function destroy($id)
{
    $services = Blog::find($id);

    if (!$services) {
        return redirect('/blog')->with('error', 'services not found');
    }

    $services->delete();

    return redirect('/blog')->with('success', 'Deleted successfully');
}

}
