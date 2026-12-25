@extends('layouts.app')

@section('content')

<div class="container students-page">

    <div class="page-header">
        <div>
            <h1>Gestion des étudiants</h1>
            <p>Consultez et gérez la liste des étudiants.</p>
        </div>

        <a href="{{ route('admin.students.create') }}" class="btn-primary">
            + Ajouter un étudiant
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <table class="students-table">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Groupe</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->group->name ?? 'Aucun groupe' }}</td>

                        <td class="actions-cell">

                            <a href="{{ route('admin.students.edit', $student->id) }}"
                               class="btn-edit">
                                Modifier
                            </a>

                            <form action="{{ route('admin.students.destroy', $student->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Supprimer
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-message">
                            Aucun étudiant trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection