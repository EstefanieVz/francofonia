<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Stand;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class StandController extends Controller
{
    public function index()
    {
        $stands = Stand::with(['team', 'collaborator'])->get();

        return view('admin.stands.index', compact('stands'));
    }

    public function create()
    {
        $teams = Team::all();
        $collaborators = User::all();

        return view('admin.stands.create', compact('teams', 'collaborators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'numero_mesa' => 'required',
            'team_id' => 'required',
            'collaborator_id' => 'required',
            'activo' => 'boolean'
        ]);

        $data['activo'] = $request->has('activo');

        Stand::create($data);

        return redirect()->route('stands.index');
    }

    public function edit(Stand $stand)
    {
        $teams = Team::all();
        $collaborators = User::all();

        return view('admin.stands.edit', compact('stand', 'teams', 'collaborators'));
    }

    public function update(Request $request, Stand $stand)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'descripcion' => 'nullable',
            'numero_mesa' => 'required',
            'team_id' => 'required',
            'collaborator_id' => 'required',
            'activo' => 'boolean'
        ]);

        $data['activo'] = $request->has('activo');

        $stand->update($data);

        return redirect()->route('stands.index');
    }

    public function destroy(Stand $stand)
    {
        $stand->delete();

        return redirect()->route('stands.index');
    }
}
