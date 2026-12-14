<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* Téléchargement du billet en PDF (design moderne dark/or). */
class TicketController extends Controller
{
    /* GET /api/tickets/{id}/pdf — PDF réservé au propriétaire du billet. */
    public function pdf(Request $request, int $id): Response
    {
        /** @var User $user */
        $user = $request->user();
        $reservation = Reservation::query()->with('match')->where('id', $id)->first();
        if (! $reservation) {
            return response()->json(['error' => 'Billet introuvable.'], 404);
        }
        if ((int) $reservation->user_id !== (int) $user->id) {
            return response()->json(['error' => 'Ce billet ne vous appartient pas.'], 403);
        }

        $match = $reservation->match;
        $standNames = [
            'nord' => 'Tribune Nord',
            'est' => 'Tribune Honneur',
            'sud' => 'Tribune Sud',
            'ouest' => 'Tribune Ouest',
        ];
        $data = [
            'code' => $reservation->code,
            'home' => $match?->home ?? '—',
            'away' => $match?->away ?? '—',
            'when' => $match?->when_text ?? '—',
            'place' => $match?->place ?? '—',
            'sport' => strtoupper($match?->sport ?? 'football'),
            'stand' => $reservation->vip ? 'Loge VIP' : ($standNames[$reservation->stand_id] ?? $reservation->stand_id),
            'sector' => $reservation->sector,
            'block' => $reservation->block,
            'row' => $reservation->row_no,
            'seat' => $reservation->col_no,
            'vip' => (int) $reservation->vip === 1,
            'price' => $reservation->price === null ? null : (int) $reservation->price,
            'guest' => $user->name,
            'email' => $user->email,
            'createdAt' => $reservation->created_at,
        ];

        $pdf = Pdf::loadView('tickets.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download($reservation->code.'.pdf');
    }
}
