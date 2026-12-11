<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Reservation;
use Carbon\Carbon;

class EquipmentStockService
{
    /**
     * Vérifier si un équipement est disponible pour une date donnée
     */
    public function checkEquipmentAvailability($equipmentId, $date, $requestedQuantity = 1)
    {
        $equipment = Equipment::find($equipmentId);
        
        if (!$equipment) {
            return [
                'available' => false,
                'message' => 'Équipement non trouvé'
            ];
        }

        // Calculer la quantité déjà réservée pour cette date
        $reservedQuantity = $this->getReservedQuantityForDate($equipmentId, $date);
        
        // Calculer la quantité disponible
        $availableQuantity = $equipment->quantité - $reservedQuantity;
        
        if ($availableQuantity >= $requestedQuantity) {
            return [
                'available' => true,
                'available_quantity' => $availableQuantity,
                'reserved_quantity' => $reservedQuantity,
                'total_quantity' => $equipment->quantité
            ];
        } else {
            return [
                'available' => false,
                'available_quantity' => $availableQuantity,
                'reserved_quantity' => $reservedQuantity,
                'total_quantity' => $equipment->quantité,
                'message' => "Stock insuffisant. Disponible: {$availableQuantity}, Demandé: {$requestedQuantity}"
            ];
        }
    }

    /**
     * Obtenir la quantité réservée d'un équipement pour une date donnée
     */
    public function getReservedQuantityForDate($equipmentId, $date)
    {
        $reservations = Reservation::whereHas('equipments', function ($query) use ($equipmentId) {
                $query->where('equipment_id', $equipmentId);
            })
            ->where('date_demande', $date)
            ->whereIn('statut', ['en attente', 'confirmée'])
            ->with('equipments')
            ->get();
        
        $totalQuantity = 0;
        foreach ($reservations as $reservation) {
            foreach ($reservation->equipments as $equipment) {
                if ($equipment->id == $equipmentId) {
                    $totalQuantity += $equipment->pivot->quantité;
                }
            }
        }
        
        return $totalQuantity;
    }

    /**
     * Vérifier la disponibilité de plusieurs équipements
     */
    public function checkMultipleEquipmentAvailability($equipmentQuantities, $date)
    {
        $results = [];
        $allAvailable = true;
        $messages = [];

        foreach ($equipmentQuantities as $equipmentId => $quantity) {
            $result = $this->checkEquipmentAvailability($equipmentId, $date, $quantity);
            $results[$equipmentId] = $result;
            
            if (!$result['available']) {
                $allAvailable = false;
                $equipment = Equipment::find($equipmentId);
                $messages[] = "{$equipment->nom}: {$result['message']}";
            }
        }

        return [
            'all_available' => $allAvailable,
            'results' => $results,
            'messages' => $messages
        ];
    }

    /**
     * Réserver des équipements pour une réservation
     */
    public function reserveEquipments($reservationId, $equipmentQuantities)
    {
        $reservation = Reservation::find($reservationId);
        
        if (!$reservation) {
            return false;
        }

        // Attacher les équipements avec leurs quantités
        $equipmentData = [];
        foreach ($equipmentQuantities as $equipmentId => $quantity) {
            $equipmentData[$equipmentId] = ['quantité' => $quantity];
        }

        $reservation->equipments()->attach($equipmentData);
        
        return true;
    }

    /**
     * Libérer les équipements d'une réservation (annulation)
     */
    public function releaseEquipments($reservationId)
    {
        $reservation = Reservation::find($reservationId);
        
        if (!$reservation) {
            return false;
        }

        $reservation->equipments()->detach();
        
        return true;
    }
} 