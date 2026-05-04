@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-dark-emphasis m-0 mb-1">Edite sua nota</h2>
                    <p class="text-muted m-0">Atualize sua nota</p>
                </div>
                <a href="{{ route('notes.index') }}" class="btn btn-warning">
                    Voltar para as Notas
                </a>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('notes.update', $note->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="title" class="form-label">Título</label>
                            <input 
                                type="text"
                                id="title"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $note->title) }}"
                                placeholder="Adicione o título"
                                autofocus>

                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label">Conteúdo</label>
                            <textarea
                                id="content"
                                name="content"
                                class="form-control @error('content') is-invalid @enderror"
                                rows="8"
                                placeholder="Adicione sua nota aqui...">{{ old('content', $note->content) }}</textarea>

                            @error('content')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-info" type="submit">
                                Salvar mudanças
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection