<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelsDog;

class DogController extends Controller
{
    public function index()
    {
        return ModelsDog::all();
    }


    public function store(Request $request)
    {
        $dog = ModelsDog::create($request->all());
        return $dog;
    }

    public function show(string $id)
    {
        return ModelsDog::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $dog = ModelsDog::findOrFail($id);
        $dog->update($request->all());
        return $dog;
    }

    public function destroy(string $id)
    {
        $dog = ModelsDog::findOrFail($id);
        $dog->delete();
        return response()->json(['message' => 'Dog deleted successfully']);
    }
}
