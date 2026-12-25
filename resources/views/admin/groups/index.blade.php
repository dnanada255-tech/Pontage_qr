@extends('layouts.app')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des groupes</h1>
            <p>Consultez et gérez les groupes de votre établissement.</p>
        </div>

        <a href="{{ route('admin.groups.create') }}" class="btn-primary">
            + Ajouter un groupe
        </a>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Message d'erreur --}}
    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom du groupe</th>
                    <th>Nombre d'étudiants</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($groups as $group)
                    <tr>
                        <td>
                            <a href="{{ route('admin.groups.show', $group->id) }}"
                                class="group-link">
                                {{ $group->name }}
                            </a>
                        </td>
                        <td>{{ $group->students->count() }}</td>

                        <td>
                            <div class="actions-cell">

                                <a href="{{ route('admin.groups.edit', $group->id) }}"
                                   class="btn-edit">
                                    Modifier
                                </a>

                                <form action="{{ route('admin.groups.destroy', $group->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Supprimer
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Aucun groupe trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn-secondary">
        Retour au dashboard
    </a>

</div>

@endsection