<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::with('user')->get();

        return view('admin.participants.index', compact('participants'));
    }

    public function publicCreate()
    {
        return view('registro');
    }

    public function publicStore(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'ciudad' => 'required',
            'municipio' => 'required',
            'sexo' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        // 1️⃣ Crear usuario automáticamente
        $user = User::create([
            'name' => $data['nombre'] . ' ' . $data['apellido_paterno'],
            'email' => $data['email'],
            'password' => Hash::make(Str::random(10)),
        ]);

        // 2️⃣ Generar código único
        $qrCodeText = Str::uuid();

        // 3️⃣ Generar imagen QR
        $qrImage = QrCode::format('png')
            ->size(300)
            ->generate($qrCodeText);

        $fileName = 'qr_' . time() . '.png';

        Storage::disk('public')->put('qrs/' . $fileName, $qrImage);

        // 4️⃣ Crear participante
        $participant = \App\Models\Participant::create([
            'user_id' => $user->id,
            'nombre' => $data['nombre'],
            'apellido_paterno' => $data['apellido_paterno'],
            'apellido_materno' => $data['apellido_materno'],
            'ciudad' => $data['ciudad'],
            'municipio' => $data['municipio'],
            'sexo' => $data['sexo'],
            'qr_code' => $qrCodeText,
        ]);

        return view('registro-exito', [
            'participant' => $participant,
            'qrPath' => asset('storage/qrs/' . $fileName)
        ]);
    }
    public function create()
    {
        $users = User::all();

        return view('admin.participants.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'nullable',
            'ciudad' => 'nullable',
            'municipio' => 'nullable',
            'sexo' => 'nullable',
            'qr_code' => 'nullable',
        ]);

        Participant::create($data);

        return redirect()->route('participants.index');
    }

    public function edit(Participant $participant)
    {
        $users = User::all();

        return view('admin.participants.edit', compact('participant', 'users'));
    }

    public function update(Request $request, Participant $participant)
    {
        $participant->update($request->all());

        return redirect()->route('participants.index');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index');
    }
}