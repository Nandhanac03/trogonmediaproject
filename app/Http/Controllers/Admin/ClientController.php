<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

    use Illuminate\Support\Str;


class ClientController extends Controller
{
    //
     public function index(Request $request)
{
    $client = Client::all();

   

    return view('client.index', compact('client'));
}


public function editPanel($id)
{
   
    $client = Client::find($id);

    return view('client.edit', compact('client'));
}


    // Admin – Add form
    public function create()
    {
        return view('client.create');
    }

    // Admin – Store product


public function store(Request $request)
{
  
   
    // Upload image if exists
    $imageName = null;

    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/client'), $imageName);
    }

    // Save data to DB
    Client::create([
       
        'image'       => $imageName,
    ]);

    return redirect()->route('client.index')
                     ->with('success', 'Service created successfully!');
}


    // Admin – Edit form
    public function edit($id)
    {

       
    $client = Client::find($id);

 
        return view('client.edit', compact('client'));
    }



public function update(Request $request, $id)
{
    $service = Client::findOrFail($id);

    $request->validate([
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {

        // Delete old image
        if ($service->image && file_exists(public_path('uploads/client/' . $service->image))) {
            unlink(public_path('uploads/client/' . $service->image));
        }

        // Upload new image
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/client'), $imageName);

        $service->image = $imageName;
    }

    $service->save();

    return redirect()->back()->with('success', 'Client updated successfully');
}




    // Admin – Delete
   public function destroy($id)
{
    $services = Client::find($id);

    if (!$services) {
        return redirect('/client')->with('error', 'services not found');
    }

    $services->delete();

    return redirect('/client')->with('success', 'Deleted successfully');
}

}
