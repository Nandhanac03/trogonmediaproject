<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

    use Illuminate\Support\Str;


class ServiceController extends Controller
{
    //
     public function index(Request $request)
{
    $services = Service::all();

   

    return view('services.index', compact('services'));
}


public function editPanel($id)
{
   
    $services = Service::find($id);

    return view('services.edit', compact('services', 'services'));
}


    // Admin – Add form
    public function create()
    {
        return view('services.create');
    }

    // Admin – Store product


public function store(Request $request)
{
  
    $request->validate([
        'name' => 'required|string|max:255',
        'desc' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
         'link' => 'nullable|url',
    ]);

    // Create slug from name
    $slug = Str::slug($request->name);

    // Upload image if exists
    $imageName = null;

    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/services'), $imageName);
    }

    // Save data to DB
    Service::create([
        'name'        => $request->name,
        'desc' => $request->desc,
        'slug'        => $slug,
        'image'       => $imageName,
        'link'       =>  $request->link,
    ]);

    return redirect()->route('services.index')
                     ->with('success', 'Service created successfully!');
}


    // Admin – Edit form
    public function edit($id)
    {

       
    $services = Service::find($id);

 
        return view('services.edit', compact('services'));
    }



public function update(Request $request, $id)
{
    $service = Service::findOrFail($id);

    // Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'desc' => 'required|string',
        'slug' => 'nullable|string|max:255',
        'link' => 'nullable|url',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

   
    $slug = $request->slug ?? Str::slug($request->name);

  
   if ($request->hasFile('image')) {

   
    if ($service->image && file_exists(public_path('uploads/services/'.$service->image))) {
        unlink(public_path('uploads/services/'.$service->image));
    }

   
    $imageName = time().'.'.$request->image->extension();

   
    $request->image->move(public_path('uploads/services'), $imageName);

    $service->image = $imageName;
}


    // Update other fields
    $service->name = $request->name;
    $service->desc = $request->desc;
    $service->slug = $slug;
    $service->link = $request->link;

    $service->save();

    return redirect()->route('services.index')->with('success', 'Service updated successfully!');
}


    // Admin – Delete
   public function destroy($id)
{
    $services = Service::find($id);

    if (!$services) {
        return redirect('/services')->with('error', 'services not found');
    }

    $services->delete();

    return redirect('/services')->with('success', 'Deleted successfully');
}

}
