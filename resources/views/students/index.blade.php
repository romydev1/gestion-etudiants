@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">Liste des étudiants</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Ajouter un étudiant</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Cours</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->first_name }}</td>
            <td>{{ $student->last_name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->course }}</td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Modifier</a>
               
                <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                    class="d-inline" 
                    data-delete="true"
                    data-name="{{ $student->first_name }} {{ $student->last_name }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Aucun étudiant trouvé.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
