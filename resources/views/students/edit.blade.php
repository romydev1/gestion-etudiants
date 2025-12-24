@extends('layouts.app')

@section('content')
<h1 class="mb-4 text-center">Modifier l'étudiant</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $student->first_name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $student->last_name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Téléphone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Cours</label>
        <input type="text" name="course" class="form-control" value="{{ old('course', $student->course) }}">
    </div>

    <button type="submit" class="btn btn-success">Mettre à jour</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Retour</a>
</form>
@endsection
