<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use App\Models\StandVisit;
use Illuminate\Http\Request;

class StandVisitController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'qr_code' => 'required',
            'stand_id' => 'required|exists:stands,id'
        ]);

        $participant = Participant::where('qr_code', $request->qr_code)->first();

        if (!$participant) {
            return response()->json(['error' => 'QR inválido'], 404);
        }

        $visitsCount = $participant->visits()
            ->where('scanned_at', '>=', now()->subMinutes(30))
            ->count();

        if ($visitsCount >= 5) {
            return response()->json([
                'error' => 'Debe esperar 30 minutos'
            ], 403);
        }

        StandVisit::create([
            'participant_id' => $participant->id,
            'stand_id' => $request->stand_id,
            'registered_by' => auth()->id(),
            'scanned_at' => now()
        ]);

        return response()->json(['success' => 'Visita registrada']);
    }
}
