<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use App\Services\TicketArtwork;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* Téléchargement du billet en PDF, au format ticket sport avec QR. */
class TicketController extends Controller
{
    public function __construct(private TicketArtwork $artwork) {}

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
        $sport = strtolower((string) ($match?->sport ?? 'football'));
        $vip = (int) $reservation->vip === 1;
        [$date, $time] = $this->splitWhen((string) ($match?->when_text ?? ''));
        $gates = [
            'nord' => 'N2',
            'est' => 'E1',
            'sud' => 'S2',
            'ouest' => 'O1',
        ];
        $titles = [
            'football' => ['FOOTBALL', 'MATCH'],
            'basket' => ['BASKETBALL', 'MATCH'],
            'tennis' => ['TENNIS', 'TOURNAMENT'],
            'ufc' => ['UFC', 'FIGHT NIGHT'],
        ];
        [$title, $subtitle] = $titles[$sport] ?? $titles['football'];
        $photos = [
            'football' => public_path('assets/stand-nord.jpg'),
            'basket' => public_path('assets/arena-nord.jpg'),
            'tennis' => public_path('assets/court-nord.jpg'),
            'ufc' => public_path('assets/octagon-nord.jpg'),
        ];

        $seat = $vip
            ? 'LOGE'
            : strtoupper((string) $reservation->block).str_pad((string) $reservation->col_no, 2, '0', STR_PAD_LEFT);
        $row = $vip ? '—' : str_pad((string) $reservation->row_no, 2, '0', STR_PAD_LEFT);
        $gate = $vip ? 'VIP' : ($gates[$reservation->stand_id] ?? strtoupper((string) $reservation->stand_id));

        $png = $this->artwork->png([
            'sport' => $sport,
            'title' => $title,
            'subtitle' => $subtitle,
            'match' => trim(($match?->home ?? '—').' — '.($match?->away ?? '—')),
            'date' => $date,
            'time' => $time,
            'place' => (string) ($match?->place ?? '—'),
            'seat' => $seat,
            'row' => $row,
            'gate' => $gate,
            'code' => (string) $reservation->code,
            'photo' => $photos[$sport] ?? $photos['football'],
        ]);

        $pdf = Pdf::loadView('tickets.pdf', [
            'code' => $reservation->code,
            'ticketImage' => 'data:image/png;base64,'.base64_encode($png),
        ])->setPaper([0, 0, 900, 349]);

        return $pdf->download($reservation->code.'.pdf');
    }

    /** @return array{0:string,1:string} */
    private function splitWhen(string $when): array
    {
        $parts = preg_split('/\s*·\s*/', $when, 2) ?: [];
        $date = trim((string) ($parts[0] ?? ''));
        $time = trim((string) ($parts[1] ?? ''));

        return [$date !== '' ? $date : '—', $time];
    }
}
