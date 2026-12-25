@extends('layouts.app')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Groupe : {{ $group->name }}</h1>
            <p>Liste des étudiants appartenant à ce groupe.</p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom complet</th>
                    <th>Email</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">
                            Aucun étudiant dans ce groupe.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.groups.index') }}" class="btn-secondary">
        Retour aux groupes
    </a>

</div>

@endsection