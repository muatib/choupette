<?php

namespace App\Services\Shipping;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ColissimoService
{
    protected $client;
    protected $apiUrl;
    protected $accountNumber;
    protected $apiKey;
    protected $contractNumber;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = config('services.colissimo.api_url');
        $this->accountNumber = config('services.colissimo.account_number');
        $this->apiKey = config('services.colissimo.api_key');
        $this->contractNumber = config('services.colissimo.contract_number');
    }

    /**
     * Calculer les frais de port Colissimo
     *
     * @param float $weight Poids en kg
     * @param string $destinationCountry Code pays de destination
     * @return float Prix de l'envoi
     */
    public function calculateShippingCost($weight, $destinationCountry = 'FR')
    {
        // Pour le moment, utilisation d'une grille tarifaire simple
        if ($destinationCountry === 'FR') {
            if ($weight <= 0.5) return 4.95;
            if ($weight <= 1) return 5.95;
            if ($weight <= 2) return 7.45;
            if ($weight <= 5) return 8.95;
            if ($weight <= 10) return 14.95;
            if ($weight <= 30) return 20.95;
            return 29.95; // > 30kg
        }

        // Tarifs internationaux (à adapter selon vos besoins)
        return 14.90;
    }

    /**
     * Générer une étiquette d'expédition
     *
     * @param array $shipmentData Données d'expédition
     * @return array Informations sur l'étiquette générée
     */
    public function createShipment($shipmentData)
    {
        try {
            // Préparer les données pour l'API Colissimo
            $data = [
                'contractNumber' => $this->contractNumber,
                'password' => $this->apiKey,
                'outputFormat' => [
                    'x' => 0,
                    'y' => 0,
                    'outputPrintingType' => 'PDF_10x15_300dpi'
                ],
                'letter' => [
                    'service' => [
                        'productCode' => 'DOM',
                        'depositDate' => date('Y-m-d'),
                        'totalAmount' => $shipmentData['total_amount']
                    ],
                    'parcel' => [
                        'weight' => $shipmentData['weight']
                    ],
                    'sender' => [
                        'senderParcelRef' => $shipmentData['order_reference'],
                        'address' => [
                            'companyName' => $shipmentData['sender_company'] ?? config('shipping.colissimo.return_address.company_name'),
                            'lastName' => $shipmentData['sender_lastname'] ?? '',
                            'firstName' => $shipmentData['sender_firstname'] ?? '',
                            'line2' => $shipmentData['sender_address'] ?? config('shipping.colissimo.return_address.line1'),
                            'countryCode' => $shipmentData['sender_country'] ?? config('shipping.colissimo.return_address.country_code'),
                            'zipCode' => $shipmentData['sender_postal_code'] ?? config('shipping.colissimo.return_address.postal_code'),
                            'city' => $shipmentData['sender_city'] ?? config('shipping.colissimo.return_address.city'),
                            'email' => $shipmentData['sender_email'] ?? config('shipping.colissimo.return_address.email'),
                            'phoneNumber' => $shipmentData['sender_phone'] ?? config('shipping.colissimo.return_address.phone')
                        ]
                    ],
                    'addressee' => [
                        'addresseeParcelRef' => $shipmentData['customer_reference'],
                        'address' => [
                            'lastName' => $shipmentData['recipient_lastname'],
                            'firstName' => $shipmentData['recipient_firstname'],
                            'line2' => $shipmentData['recipient_address'],
                            'countryCode' => $shipmentData['recipient_country'],
                            'zipCode' => $shipmentData['recipient_postal_code'],
                            'city' => $shipmentData['recipient_city'],
                            'email' => $shipmentData['recipient_email'],
                            'phoneNumber' => $shipmentData['recipient_phone']
                        ]
                    ]
                ]
            ];

            // Si adresse complémentaire
            if (!empty($shipmentData['recipient_address_complement'])) {
                $data['letter']['addressee']['address']['line3'] = $shipmentData['recipient_address_complement'];
            }

            // Appel à l'API Colissimo
            $response = $this->client->post($this->apiUrl . '/generateLabel', [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            // Vérifier si l'appel a réussi
            if (isset($result['labelV2Response']) && isset($result['labelV2Response']['labelResponse'])) {
                $labelResponse = $result['labelV2Response']['labelResponse'];

                // Succès
                return [
                    'success' => true,
                    'tracking_number' => $labelResponse['parcelNumber'],
                    'label_url' => $labelResponse['pdfUrl'] ?? null,
                    'label_data' => $labelResponse['label'] ?? null, // Base64 PDF
                    'status' => 'created'
                ];
            } else {
                throw new \Exception('Erreur lors de la génération de l\'étiquette: ' . json_encode($result));
            }

        } catch (\Exception $e) {
            Log::error('Erreur Colissimo lors de la création d\'expédition', [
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
     * Suivre un colis Colissimo
     *
     * @param string $trackingNumber Numéro de suivi
     * @return array Informations de suivi
     */
    public function trackShipment($trackingNumber)
    {
        try {
            // Appel à l'API de suivi Colissimo
            $response = $this->client->get($this->apiUrl . '/tracking', [
                'query' => [
                    'accountNumber' => $this->accountNumber,
                    'apiKey' => $this->apiKey,
                    'parcelNumber' => $trackingNumber
                ],
                'headers' => [
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            // Vérifier si l'appel a réussi
            if (isset($result['status']) && $result['status'] === 'OK') {
                return [
                    'success' => true,
                    'status' => $result['shipment']['event'][0]['code'] ?? 'unknown',
                    'status_text' => $result['shipment']['event'][0]['label'] ?? 'Statut inconnu',
                    'tracking_url' => 'https://www.laposte.fr/outils/suivre-vos-envois?code=' . $trackingNumber,
                    'events' => $result['shipment']['event'] ?? [],
                    'estimated_delivery' => $result['shipment']['estimatedDeliveryDate'] ?? null
                ];
            } else {
                throw new \Exception('Erreur lors du suivi: ' . json_encode($result));
            }

        } catch (\Exception $e) {
            Log::error('Erreur Colissimo lors du suivi', [
                'error' => $e->getMessage(),
                'tracking_number' => $trackingNumber
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'tracking_url' => 'https://www.laposte.fr/outils/suivre-vos-envois?code=' . $trackingNumber
            ];
        }
    }
}
