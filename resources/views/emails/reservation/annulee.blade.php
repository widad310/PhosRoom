@component('mail::message')
# 🚨 Annulation de Réservation

**Bonjour Administrateur,**

Une réservation a été annulée par l'utilisateur **{{ $reservation->utilisateur->nom }} {{ $reservation->utilisateur->prenom }}** ({{ $reservation->utilisateur->email }}).

## 📋 Détails de la réservation annulée :

**Salle :** {{ $reservation->salle->nom }}  
**Utilisateur :** {{ $reservation->utilisateur->nom }} {{ $reservation->utilisateur->prenom }}  
**Email de l'utilisateur :** {{ $reservation->utilisateur->email }}  
**Date de réservation :** {{ is_object($reservation->date_demande) ? $reservation->date_demande->format('d/m/Y') : $reservation->date_demande }}  
**Heure :** {{ $reservation->heure_debut }} - {{ $reservation->heure_fin }}  
**Date d'annulation :** {{ now()->format('d/m/Y à H:i') }}

## 📊 Informations supplémentaires :

- **Nombre de participants :** {{ $reservation->nbr_participants ?? 'Non spécifié' }}
- **Demi-journée :** {{ $reservation->demi_journee_choix ? 'Oui' : 'Non' }}
- **Motif de réservation :** {{ $reservation->motif ?? 'Non spécifié' }}

---

**Action requise :** Aucune action immédiate requise. La salle est maintenant disponible pour d'autres réservations.

@component('mail::button', ['url' => route('admin.reservations.index')])
Voir toutes les réservations
@endcomponent

Cordialement,  
**{{ $reservation->utilisateur->nom }} {{ $reservation->utilisateur->prenom }}**  
*Utilisateur qui a annulé la réservation*

---
*Cet email a été envoyé automatiquement par le système de gestion des réservations.*
@endcomponent 