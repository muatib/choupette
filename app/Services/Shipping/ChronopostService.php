<?php

namespace App\Services\Shipping;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ChronopostService
{
    protected $client;
    protected $apiUrl;
    protected $accountNumber;
    protected $apiKey;
    protected $contractNumber;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = config('services.chronopost.api_url');
        $this->accountNumber = config('services.chronopost.account_number');
        $this->apiKey = config('services.chronopost.api_key');
        $this->contractNumber = config('services.chronopost.contract_number');
    }

    /**
     * Calculer les frais de port Chronopost
     *
     * @param float $weight Poids en kg
     * @param string $destinationCountry Code pays de destination
     * @param bool $express Si l'envoi est en express ou standard
     * @return float Prix de l'envoi
     */
    public function calculateShippingCost($weight, $destinationCountry = 'FR', $express = true)
    {
        // Pour le moment, utilisation d'une grille tarifaire simple
        if ($destinationCountry === 'FR') {
            if ($express) {
                // Tarifs Chronopost Express
                if ($weight <= 1) return 14.90;
                if ($weight <= 2) return 16.90;
                if ($weight <= 5) return 19.90;
                if ($weight <= 10) return 24.90;
                if ($weight <= 30) return 34.90;
                return 44.90; // > 30kg
            } else {
                // Tarifs Chronopost Standard (moins cher)
                if ($weight <= 1) return 10.90;
                if ($weight <= 2) return 12.90;
                if ($weight <= 5) return 15.90;
                if ($weight <= 10) return 20.90;
                if ($weight <= 30) return 30.90;
                return 40.90; // > 30kg
            }
        }

        // Tarifs internationaux (à adapter selon vos besoins)
        return $express ? 29.90 : 24.90;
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
            // Déterminer le code produit Chronopost
            $productCode = $shipmentData['express'] ? '01' : '02'; // 01=Express, 02=Standard

            // Préparer les données pour l'API Chronopost
            $data = [
                'accountNumber' => $this->accountNumber,
                'password' => $this->apiKey,
                'version' => '2.0',
                'shipmentNumber' => $shipmentData['order_reference'],
                'customerNumber' => $shipmentData['customer_reference'],
                'productCode' => $productCode,
                'shipDate' => date('Y-m-d'),
                'weight' => $shipmentData['weight'],
                'sender' => [
                    'name' => $shipmentData['sender_company'] ?? config('app.name'),
                    'address1' => $shipmentData['sender_address'] ?? '',
                    'city' => $shipmentData['sender_city'] ?? '',
                    'zipCode' => $shipmentData['sender_postal_code'] ?? '',
                    'countryCode' => $shipmentData['sender_country'] ?? 'FR',
                    'email' => $shipmentData['sender_email'] ?? '',
                    'phone' => $shipmentData['sender_phone'] ?? '',
                ],
                'recipient' => [
                    'name' => $shipmentData['recipient_firstname'] . ' ' . $shipmentData['recipient_lastname'],
                    'address1' => $shipmentData['recipient_address'],
                    'address2' => $shipmentData['recipient_address_complement'] ?? '',
                    'city' => $shipmentData['recipient_city'],
                    'zipCode' => $shipmentData['recipient_postal_code'],
                    'countryCode' => $shipmentData['recipient_country'],
                    'email' => $shipmentData['recipient_email'],
                    'phone' => $shipmentData['recipient_phone'] ?? '',
                ],
                'options' => [
                    'notification' => true,
                ],
                'service' => [
                    'productType' => $productCode,
                    'saturdayDelivery' => $shipmentData['saturday_delivery'] ?? false,
                    'codAmount' => $shipmentData['cod_amount'] ?? 0,
                ]
            ];

            // Appel à l'API Chronopost
            $response = $this->client->post($this->apiUrl . '/createShipping', [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            // Vérifier si l'appel a réussi
            if (isset($result['success']) && $result['success'] === true) {
                // Succès
                return [
                    'success' => true,
                    'tracking_number' => $result['trackingNumber'],
                    'label_url' => $result['labelURL'] ?? null,
                    'label_data' => $result['labelData'] ?? null, // Base64 PDF
                    'status' => 'created'
                ];
            } else {
                throw new \Exception('Erreur lors de la génération de l\'étiquette: ' . ($result['message'] ?? json_encode($result)));
            }

        } catch (\Exception $e) {
            Log::error('Erreur Chronopost lors de la création d\'expédition', [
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
     * Suivre un colis Chronopost
     *
     * @param string $trackingNumber Numéro de suivi
     * @return array Informations de suivi
     */
    public function trackShipment($trackingNumber)
    {
        try {
            // Appel à l'API de suivi Chronopost
            $response = $this->client->get($this->apiUrl . '/trackShipment', [
                'query' => [
                    'accountNumber' => $this->accountNumber,
                    'password' => $this->apiKey,
                    'trackingNumber' => $trackingNumber
                ],
                'headers' => [
                    'Accept' => 'application/json'
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            // Vérifier si l'appel a réussi
            if (isset($result['success']) && $result['success'] === true) {
                return [
                    'success' => true,
                    'status' => $result['status'] ?? 'unknown',
                    'status_text' => $result['statusText'] ?? 'Statut inconnu',
                    'tracking_url' => 'https://www.chronopost.fr/tracking-no-cms/suivi-page?listeNumerosLT=' . $trackingNumber,
                    'events' => $result['events'] ?? [],
                    'estimated_delivery' => $result['estimatedDeliveryDate'] ?? null
                ];
            } else {
                throw new \Exception('Erreur lors du suivi: ' . ($result['message'] ?? json_encode($result)));
            }

        } catch (\Exception $e) {
            Log::error('Erreur Chronopost lors du suivi', [
                'error' => $e->getMessage(),
                'tracking_number' => $trackingNumber
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'tracking_url' => 'https://www.chronopost.fr/tracking-no-cms/suivi-page?listeNumerosLT=' . $trackingNumber
            ];
        }
    }
}
