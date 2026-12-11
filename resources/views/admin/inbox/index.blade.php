@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-inbox me-2"></i>Boîte de réception
        </h1>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Messages reçus</h6>
                </div>
                <div class="card-body">
                    @if($messages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>De</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($messages as $message)
                                        <tr class="{{ !$message->read_at ? 'table-warning' : '' }}">
                                            <td>
                                                <strong>{{ $message->sender->nom }} {{ $message->sender->prenom }}</strong><br>
                                                <small class="text-muted">{{ $message->sender->email }}</small>
                                            </td>
                                            <td>
                                                {{ Str::limit($message->message, 100) }}
                                            </td>
                                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($message->read_at)
                                                    <span class="badge bg-success">Lu</span>
                                                @else
                                                    <span class="badge bg-warning">Non lu</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.inbox.show', $message->id) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Voir
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun message reçu pour le moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 