@component('mail::message')
# Mise à jour de votre réservation

Bonjour {{ $reservation->formateur->nom }},

Le statut de votre réservation pour la salle **{{ $reservation->salle->nom }}** prévue le **{{ $reservation->date_demande->format('d/m/Y') }}** a été modifié.

**Nouveau statut :** {{ ucfirst($reservation->statut) }}

Merci de consulter la plateforme pour plus de détails.

@component('mail::button', ['url' => route('users.reservations.show', $reservation->id)])
Voir la réservation
@endcomponent

Cordialement,  
{{ config('app.name') }}
@endcomponent
