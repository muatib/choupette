<?php

namespace App\Services\Shipping;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class MondialRelayService
{
    protected $client;
    protected $apiUrl;
    protected $shopId;
    protected $apiKey;
    protected $country;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = config('services.mondial_relay.api_url');
        $this->shopId = config('services.mondial_relay.shop_id');
        $this->apiKey = config('services.mondial_relay.api_key');
        $this->country = config('services.mondial_relay.country', 'FR');
    }

    /**
     * Calculer les frais de port Mondial Relay
     *
     * @param float $weight Poids en kg
     * @param string $destinationCountry Code pays de destination
     * @return float Prix de l'envoi
     */
    public function calculateShippingCost($weight, $destinationCountry = 'FR')
    {
        // Pour le moment, utilisation d'une grille tarifaire simple
        if ($destinationCountry === 'FR') {
            if ($weight <= 3) return 4.50;
            if ($weight <= 5) return 5.90;
            if ($weight <= 10) return 7.50;
            if ($weight <= 20) return 9.90;
            if ($weight <= 30) return 15.90;
            return 19.90; // > 30kg
        }

        // Tarifs internationaux
        if (in_array($destinationCountry, ['BE', 'LU', 'NL', 'DE', 'ES', 'IT'])) {
            if ($weight <= 3) return 6.50;
            if ($weight <= 5) return 8.90;
            if ($weight <= 10) return 12.50;
            if ($weight <= 20) return 19.90;
            return 29.90; // > 20kg
        }

        return 29.90; // Autres pays européens
    }

    /**
     * Rechercher les points relais à proximité d'un code postal
     *
     * @param string $postalCode Code postal
     * @param string $countryCode Code pays (FR par défaut)
     * @param int $radius Rayon de recherche en km (10 par défaut)
     * @return array Liste des points relais
     */
    public function findRelayPoints($postalCode, $countryCode = 'FR', $radius = 10)
    {
        try {
            // Préparation des paramètres
            $params = [
                'Enseigne' => $this->shopId,
                'Pays' => $countryCode,
                'CP' => $postalCode,
                'RayonRecherche' => $radius,
                'NombreResultats' => 10
            ];

            // Calcul de la sécurité selon l'API Mondial Relay
            $params['Security'] = $this->generateSecurityKey($params);

            // Appel à l'API
            $response = $this->client->post($this->apiUrl . '/WSI4_PointRelais_Recherche.asmx', [
                'form_params' => $params,
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ]
            ]);

            // Traitement de la réponse XML
            $xml = simplexml_load_string($response->getBody()->getContents());

            // Transformation en tableau
            return $this->parseRelayPointsResponse($xml);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la recherche de points relais Mondial Relay', [
                'error' => $e->getMessage(),
                'postalCode' => $postalCode
            ]);

            return [];
        }
    }

    /**
     * Générer l'étiquette d'expédition pour Mondial Relay
     *
     * @param array $shipmentData Données d'expédition
     * @return array Informations sur l'étiquette générée
     */
    public function createShipment($shipmentData)
    {
        try {
            // Préparation des paramètres selon la doc Mondial Relay
            $params = [
                'Enseigne' => $this->shopId,
                'ModeCol' => 'CCC', // Collecte en agence
                'ModeLiv' => '24R', // Livraison en point relais
                'NDossier' => $shipmentData['order_reference'],
                'NClient' => $shipmentData['customer_reference'],
                'Expe_Langage' => 'FR',
                'Expe_Ad1' => $shipmentData['sender_name'],
                'Expe_Ad2' => $shipmentData['sender_address'],
                'Expe_Ad3' => '',
                'Expe_Ville' => $shipmentData['sender_city'],
                'Expe_CP' => $shipmentData['sender_postal_code'],
                'Expe_Pays' => 'FR',
                'Expe_Tel1' => $shipmentData['sender_phone'],
                'Expe_Mail' => $shipmentData['sender_email'],
                'Dest_Langage' => 'FR',
                'Dest_Ad1' => $shipmentData['recipient_name'],
                'Dest_Ad2' => $shipmentData['recipient_address'],
                'Dest_Ad3' => $shipmentData['recipient_address_complement'] ?? '',
                'Dest_Ville' => $shipmentData['recipient_city'],
                'Dest_CP' => $shipmentData['recipient_postal_code'],
                'Dest_Pays' => 'FR',
                'Dest_Tel1' => $shipmentData['recipient_phone'],
                'Dest_Mail' => $shipmentData['recipient_email'],
                'Poids' => $shipmentData['weight'] * 1000, // En grammes
                'NbColis' => 1,
                'CRT_Valeur' => 0,
                'COL_Rel_Pays' => 'FR',
                'COL_Rel' => '',
                'LIV_Rel_Pays' => 'FR',
                'LIV_Rel' => $shipmentData['relay_point_id']
            ];

            // Calcul de la sécurité
            $params['Security'] = $this->generateSecurityKey($params);

            // Appel à l'API
            $response = $this->client->post($this->apiUrl . '/WSI2_CreationExpedition.asmx', [
                'form_params' => $params,
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ]
            ]);

            // Traitement de la réponse XML
            $xml = simplexml_load_string($response->getBody()->getContents());

            // Si erreur
            if ((string)$xml->STAT != '0') {
                throw new \Exception('Erreur Mondial Relay: ' . (string)$xml->STAT);
            }

            // Succès
            return [
                'success' => true,
                'tracking_number' => (string)$xml->ExpeditionNum,
                'label_url' => (string)$xml->URL_Etiquette,
                'status' => 'created'
            ];

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création d\'expédition Mondial Relay', [
                'error' => $e->getMessage(),
                'data' => $shipmentData
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Suivre un colis Mondial Relay
     *
     * @param string $trackingNumber Numéro de suivi
     * @return array Informations de suivi
     */
    public function trackShipment($trackingNumber)
    {
        try {
            // Préparation des paramètres
            $params = [
                'Enseigne' => $this->shopId,
                'Expedition' => $trackingNumber,
                'Langue' => 'FR'
            ];

            // Calcul de la sécurité
            $params['Security'] = $this->generateSecurityKey($params);

            // Appel à l'API
            $response = $this->client->post($this->apiUrl . '/WSI2_TracingColisDetaille.asmx', [
                'form_params' => $params,
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ]
            ]);

            // Traitement de la réponse XML
            $xml = simplexml_load_string($response->getBody()->getContents());

            // Si erreur
            if ((string)$xml->STAT != '0') {
                throw new \Exception('Erreur Mondial Relay lors du suivi: ' . (string)$xml->STAT);
            }

            // Formater les événements de suivi
            $events = [];
            foreach ($xml->Tracing->Libelle as $event) {
                $events[] = [
                    'date' => (string)$event['Date'],
                    'text' => (string)$event,
                ];
            }

            // Déterminer le statut actuel
            $status = 'unknown';
            $statusText = 'Statut inconnu';

            if (count($events) > 0) {
                $lastEvent = $events[0];
                $statusText = $lastEvent['text'];

                // Déterminer le code statut (à adapter selon les codes retournés par Mondial Relay)
                if (strpos($statusText, 'livré') !== false) {
                    $status = 'delivered';
                } elseif (strpos($statusText, 'en cours de livraison') !== false) {
                    $status = 'in_delivery';
                } elseif (strpos($statusText, 'en transit') !== false) {
                    $status = 'in_transit';
                } elseif (strpos($statusText, 'expédié') !== false) {
                    $status = 'shipped';
                }
            }

            return [
                'success' => true,
                'status' => $status,
                'status_text' => $statusText,
                'tracking_url' => 'https://www.mondialrelay.fr/suivi-de-colis/?numcolis=' . $trackingNumber,
                'events' => $events
            ];

        } catch (\Exception $e) {
            Log::error('Erreur lors du suivi Mondial Relay', [
                'error' => $e->getMessage(),
                'tracking_number' => $trackingNumber
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'tracking_url' => 'https://www.mondialrelay.fr/suivi-de-colis/?numcolis=' . $trackingNumber
            ];
        }
    }

    /**
     * Génère le code de sécurité requis par l'API Mondial Relay
     */
    private function generateSecurityKey($params)
    {
        // Concaténation des valeurs selon la doc Mondial Relay
        $concatenated = '';
        foreach ($params as $value) {
            $concatenated .= $value;
        }

        // Ajout de la clé privée
        $concatenated .= $this->apiKey;

        // Hachage MD5 en majuscules
        return strtoupper(md5($concatenated));
    }

    /**
     * Parse la réponse XML des points relais
     */
    private function parseRelayPointsResponse($xml)
    {
        $points = [];

        if ((string)$xml->STAT === '0') {
            // Parcourir les points relais (maximum 10)
            for ($i = 1; $i <= 10; $i++) {
                $pointNode = $xml->{"PointRelais_$i"};

                if (empty((string)$pointNode->CP)) {
                    continue; // Point relais vide
                }

                $points[] = [
                    'id' => (string)$pointNode->Num,
                    'name' => (string)$pointNode->LgAdr1,
                    'address' => (string)$pointNode->LgAdr3,
                    'additional_address' => (string)$pointNode->LgAdr4,
                    'postal_code' => (string)$pointNode->CP,
                    'city' => (string)$pointNode->Ville,
                    'country' => (string)$pointNode->Pays,
                    'latitude' => (string)$pointNode->Latitude,
                    'longitude' => (string)$pointNode->Longitude,
                    'distance' => (string)$pointNode->Distance / 1000, // en km
                    'opening_hours' => $this->parseOpeningHours($pointNode)
                ];
            }
        }

        return $points;
    }

    /**
     * Parse les horaires d'ouverture du point relais
     */
    private function parseOpeningHours($pointNode)
    {
        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        $hours = [];

        foreach ($days as $index => $day) {
            $dayNumber = $index + 1;
            $morning = [
                'open' => (string)$pointNode->{"Horaires_$dayNumber"}->string[0],
                'close' => (string)$pointNode->{"Horaires_$dayNumber"}->string[1]
            ];

            $afternoon = [
                'open' => (string)$pointNode->{"Horaires_$dayNumber"}->string[2],
                'close' => (string)$pointNode->{"Horaires_$dayNumber"}->string[3]
            ];

            // Vérifier si le point est fermé ce jour
            $isClosed = $morning['open'] === '0000' &&
                       $morning['close'] === '0000' &&
                       $afternoon['open'] === '0000' &&
                       $afternoon['close'] === '0000';

            if ($isClosed) {
                $hours[$day] = 'Fermé';
            } else {
                $morningHours = $this->formatHours($morning['open']) . ' - ' . $this->formatHours($morning['close']);
                $afternoonHours = $this->formatHours($afternoon['open']) . ' - ' . $this->formatHours($afternoon['close']);

                // Si fermé le matin
                if ($morning['open'] === '0000' && $morning['close'] === '0000') {
                    $hours[$day] = $afternoonHours;
                }
                // Si fermé l'après-midi
                elseif ($afternoon['open'] === '0000' && $afternoon['close'] === '0000') {
                    $hours[$day] = $morningHours;
                }
                // Ouvert matin et après-midi
                else {
                    $hours[$day] = $morningHours . ' / ' . $afternoonHours;
                }
            }
        }

        return $hours;
    }

    /**
     * Formate les heures (format 0000 -> 00:00)
     */
    private function formatHours($time)
    {
        if ($time === '0000') {
            return '00:00';
        }

        return substr($time, 0, 2) . ':' . substr($time, 2, 2);
    }
}
