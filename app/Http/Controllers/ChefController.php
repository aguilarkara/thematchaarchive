<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    public function index()
    {
        return Chef::all();
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'chef_name' => 'required|string|max:255',
            'chef_age' => 'nullable|integer|min:18',
            'chef_experience' => 'nullable|integer|min:0',
            'chef_specialty' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $chef = Chef::create($validatedData);
        return response()->json($chef, 201); 
    }
    
    public function destroy(string $id)
    {
        Chef::findOrFail($id)->delete();
        return response()->json(null, 204); 
    }

    public function show(string $id)
    {
        return Chef::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'chef_name' => 'required|string|max:255',
            'chef_age' => 'nullable|integer|min:18',
            'chef_experience' => 'nullable|integer|min:0',
            'chef_specialty' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $chef = Chef::findOrFail($id);
        $chef->update($validatedData);
        
        return response()->json($chef, 200);
    }
    
}