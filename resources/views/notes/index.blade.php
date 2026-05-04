@extends('layouts.app')

@section('content')
    <div row justify-content-center>
        <div col-12 col-xl-10>

            @include('partials.success-message')

            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h2 class="fw-bold mb-2">Notas</h2>
                    <p class="text-muted mb-0">Guarde suas notas num só lugar</p>
                </div>
                <a href="{{ route('notes.create') }}" class="btn btn-info">
                    Criar Nova Nota
                </a>
            </div>

            <table class="table table-striped table-hover table-bordered border border-info-subtle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Título</th>
                        <th scope="col">Conteúdo</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notes as $note)
                    <tr>
                        <th scope="row"> {{ $note->id }} </th>
                        <td> {{ $note->title }} </td>
                        <td> {{ Str::limit($note->content, 30) }} </td>
                        <td class="d-flex">
                            <a href="{{ route('notes.show', $note->id) }}" class="btn btn-primary me-2">Mostrar</a>
                            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning me-2">Editar</a>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="m-0">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Deseja realmente deletar essa nota?')">
                                Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <td colspan="5" class="text-center">Nenhums nota encontrada</td>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-end mt-4">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
@endsection