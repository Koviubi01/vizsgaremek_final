<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Inspection;

class InspectionController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        // Felhasználó role-jainak lekérdezése
        $roles = DB::table('user_role')
            ->where('userid', $user->id)
            ->pluck('roleid')
            ->toArray();

        // Ellenőrzés: csak 1,2,4 engedélyezett
        if (!array_intersect($roles, [1, 2, 4])) {
            return redirect()->back()->with('hiba', 'Nincs jogosultságod beírást rögzíteni!');
        }

        // Validáció
        $request->validate([
            'record' => 'required|string',
            'recordedid' => 'required|integer|exists:users,id',
            'roomid' => 'required|integer|exists:rooms,roomid',
        ]);

        // Mentés
        Inspection::create([
            'record' => $request->record,
            'recordedid' => $request->recordedid,
            'roomid' => $request->roomid,
            'recorderid' => $user->id,
            'user_presence' => '1',
            'date' => now(),
        ]);

        return redirect()->back()->with('siker', 'Beírás mentve!');
    }
}
