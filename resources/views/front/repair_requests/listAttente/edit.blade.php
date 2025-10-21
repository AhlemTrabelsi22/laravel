@extends('front.layouts.template')

@section('title', 'Modifier la demande de réparation')

@section('content')
<div class="container mt-4">
    <h2>Modifier la demande : {{ $request->listing->title }}</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('repair.requests.update', $request->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $request->description) }}</textarea>
        </div>

        <div class="mb-3">
    <label for="status" class="form-label">État de la demande</label>
    <select name="status" id="status" class="form-control">
        <option value="pending" {{ $request->status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="in_progress" {{ $request->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
        <option value="finished" {{ $request->status === 'finished' ? 'selected' : '' }}>Finished</option>
       
    </select>
</div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('repair.requests.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
