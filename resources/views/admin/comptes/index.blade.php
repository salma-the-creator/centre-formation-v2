@extends('layouts.espace')

@section('title', 'Comptes utilisateurs')

@section('content')
    <h1>Comptes utilisateurs</h1>

    <p><a href="{{ route('admin.comptes.create') }}">+ Nouveau compte</a></p>

    <form method="GET" action="{{ route('admin.comptes.index') }}">
        <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Nom ou email">
        <select name="role">
            <option value="">Tous les rôles</option>
            @foreach (\App\Models\User::ROLES as $r)
                <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button type="submit">Rechercher</button>
        @if ($recherche !== '' || $role)
            <a href="{{ route('admin.comptes.index') }}">Réinitialiser</a>
        @endif
    </form>

    <table border="1" cellpadding="6" style="border-collapse: collapse; margin-top: 1rem; width: 100%;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.comptes.edit', $user) }}">Modifier</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun compte trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links('pagination::bootstrap-5') }}
@endsection
