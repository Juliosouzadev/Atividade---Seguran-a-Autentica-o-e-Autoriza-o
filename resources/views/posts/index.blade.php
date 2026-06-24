@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Criar Novo Post</h2>

```
<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="conteudo">O que você está pensando?</label>

        <textarea
            name="conteudo"
            id="conteudo"
            rows="5"
            placeholder="Escreva seu post aqui..."
            required>{{ old('conteudo') }}</textarea>

        @error('conteudo')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Publicar Post</button>
    <a href="{{ route('posts.index') }}" class="btn-cancelar">Cancelar</a>
</form>
```

</div>

@if ($posts->isEmpty())

```
<div style="background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; text-align: center; border-radius: 12px; margin-top: 20px;">
    <div style="font-size: 3rem; margin-bottom: 15px;">🎵</div>
    <h2>Nenhum post por aqui...</h2>
</div>
```

@else

```
<div class="songs-list">

    @foreach ($posts as $index => $post)

        <div class="song-item">

            <div class="song-details">

                <span class="song-index">{{ $index + 1 }}</span>

                <div>

                    <span class="song-title">{{ $post->conteudo }}</span>

                    <div class="song-album-info">

                        Autor:

                        @if ($post->user)
                            {{ $post->user->name }}
                        @else
                            <span style="color: var(--text-muted);">
                                Usuário não encontrado
                            </span>
                        @endif

                        @if(auth()->check() && auth()->id() === $post->user_id)

                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Deletar
                                </button>
                            </form>

                            <a href="{{ route('posts.edit', $post) }}">
                                Editar
                            </a>

                        @endif

                        <hr>

                        <h4>Comentários</h4>

                        @forelse ($post->comentarios as $comentario)

                            <div style="margin-top:10px; padding:10px; border:1px solid #444; border-radius:5px;">

                                <strong>{{ $comentario->user->name }}</strong>

                                <br>

                                {{ $comentario->conteudo }}

                                @if(auth()->id() == $comentario->user_id)

                                    <form action="/comentarios/{{ $comentario->id }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit">
                                            Deletar Comentário
                                        </button>

                                    </form>

                                @endif

                            </div>

                        @empty

                            <p>Sem comentários.</p>

                        @endforelse

                        @if(auth()->check())

                            <form action="/comentarios" method="POST">

                                @csrf

                                <input
                                    type="hidden"
                                    name="post_id"
                                    value="{{ $post->id }}">

                                <input
                                    type="text"
                                    name="conteudo"
                                    placeholder="Digite um comentário">

                                <button type="submit">
                                    Comentar
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>
```

@endif

@endsection
