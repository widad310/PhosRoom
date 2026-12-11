<div class="sidebar position-fixed" id="sidebar">
    <h4 class="p-3 border-bottom">Admin Panel</h4>
    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="{{ route('admin.reservations.index') }}"><i class="fas fa-calendar me-2"></i> Réservations</a>
    <a href="{{ route('admin.rooms.index') }}"><i class="fas fa-door-closed me-2"></i> Salles</a>
    <a href="{{ route('admin.equipments.index') }}"><i class="fas fa-tools me-2"></i> Équipements</a>
    <a href="{{ route('admin.users.index') }}"><i class="fas fa-users me-2"></i> Utilisateurs</a>
    <a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i> Déconnexion</a>
</div>
