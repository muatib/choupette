<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Services\Shipping\MondialRelayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RelayPointController extends Controller
{
    protected $mondialRelayService;

    public function __construct(MondialRelayService $mondialRelayService)
    {
        $this->mondialRelayService = $mondialRelayService;
    }

    /**
     * Recherche des points relais par code postal
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $request->validate([
            'postal_code' => 'required|string|min:5|max:5',
            'country_code' => 'nullable|string|size:2',
            'radius' => 'nullable|integer|min:1|max:30',
        ]);

        $postalCode = $request->input('postal_code');
        $countryCode = $request->input('country_code', 'FR');
        $radius = $request->input('radius', 10);

        // Utiliser le cache pour éviter de trop solliciter l'API
        $cacheKey = "relay_points_{$countryCode}_{$postalCode}_{$radius}";
        $cacheTime = 60 * 24; // 24 heures

        $relayPoints = Cache::remember($cacheKey, $cacheTime, function () use ($postalCode, $countryCode, $radius) {
            return $this->mondialRelayService->findRelayPoints($postalCode, $countryCode, $radius);
        });

        return response()->json([
            'success' => true,
            'points' => $relayPoints,
            'count' => count($relayPoints),
        ]);
    }

    /**
     * Obtenir les détails d'un point relais
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function details($id)
    {
        // Validation de l'ID
        if (empty($id)) {
            return response()->json([
                'success' => false,
                'message' => 'ID du point relais requis'
            ], 400);
        }

        // Chercher le point relais dans le cache
        $cacheKey = "relay_point_details_{$id}";
        $cacheTime = 60 * 24; // 24 heures

        $pointDetails = Cache::remember($cacheKey, $cacheTime, function () use ($id) {
            // En situation réelle, vous feriez un appel à l'API Mondial Relay
            // Pour cet exemple, nous utilisons des données fictives

            return [
                'id' => $id,
                'name' => 'Point Relais ' . $id,
                'address' => '123 rue Example',
                'postal_code' => '75000',
                'city' => 'Paris',
                'opening_hours' => [
                    'Lundi' => '09:00 - 19:00',
                    'Mardi' => '09:00 - 19:00',
                    'Mercredi' => '09:00 - 19:00',
                    'Jeudi' => '09:00 - 19:00',
                    'Vendredi' => '09:00 - 19:00',
                    'Samedi' => '10:00 - 17:00',
                    'Dimanche' => 'Fermé'
                ],
                'latitude' => 48.8566,
                'longitude' => 2.3522
            ];
        });

        return response()->json([
            'success' => true,
            'point' => $pointDetails
        ]);
    }
}
