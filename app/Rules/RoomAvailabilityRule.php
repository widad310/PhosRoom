<?php

namespace App\Rules;

use App\Models\Reservation;
use Illuminate\Contracts\Validation\Rule;

class RoomAvailabilityRule implements Rule
{
    protected $salleId;
    protected $excludeReservationId;

    public function __construct($salleId, $excludeReservationId = null)
    {
        $this->salleId = $salleId;
        $this->excludeReservationId = $excludeReservationId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $query = Reservation::where('salle_id', $this->salleId)
            ->where('date_demande', $value)
            ->whereIn('statut', ['en attente', 'confirmée']);

        if ($this->excludeReservationId) {
            $query->where('id', '!=', $this->excludeReservationId);
        }

        return !$query->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Cette salle est déjà réservée pour cette date. Veuillez choisir une autre date ou une autre salle.';
    }
}
