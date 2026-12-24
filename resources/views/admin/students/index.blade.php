
@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Gestion des étudiants</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('admin.students.create') }}">
        Ajouter un étudiant
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Groupe</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $student)

                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->group->name ?? 'Aucun groupe' }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="3">Aucun étudiant trouvé.</td>
                </tr>

            @endforelse
        </tbody>

    </table>

</div>

@endsection
