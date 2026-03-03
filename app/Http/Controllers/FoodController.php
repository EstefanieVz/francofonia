<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{    
    public function index()
    {
        $foods = Food::with('team')->get()->map(function ($food) {
        $food->imagen_url = $food->imagen
            ? asset('storage/foods/' . $food->imagen)
            : asset('images/default-food.png');

        return $food;
    });

    return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        $teams = Team::all();

        return view('admin.foods.create', compact('teams'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'ingredientes' => 'nullable',
            'team_id' => 'required',
            'imagen' => 'nullable|image'
        ]);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')
                ->store('foods', 'public');
        }

        Food::create($data);

        return redirect()->route('foods.index');
    }

    public function show(Food $food)
    {
        return $food->load('team');
    }

    public function update(Request $request, Food $food)
    {
        $food->update($request->all());
        return $food;
    }

    public function destroy(Food $food)
    {
        $food->delete();
        return response()->json(['message' => 'Platillo eliminado']);
    }
}
