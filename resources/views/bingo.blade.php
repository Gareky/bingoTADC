@extends('layouts.app')

@section('content')
<div class="container circus-container py-5">
    <h2 class="text-center circus-title mb-4">🎪 Generar Bingo Digital Circus 🎭</h2>
    <form method="POST" action="{{ url('/generate-bingo') }}" class="p-4 shadow circus-form rounded">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label circus-label">Nombre de usuario</label>
            <input type="text" class="form-control circus-input" id="username" name="username" required>
        </div>
        <h4 class="text-center mt-4 mb-3 circus-subtitle">✨ Teorías o ideas (25 casillas) ✨</h4>
        <div class="row">
            @for ($i = 0; $i < 25; $i++)
                <div class="col-md-6 col-lg-4 mb-3">
                    <label for="theories{{ $i }}" class="circus-label">Casilla {{ $i+1 }}</label>
                    <input type="text" class="form-control circus-input" name="theories[]" id="theories{{ $i }}" required>
                </div>
            @endfor
        </div>
        <div class="text-center mt-4">
            <button type="submit" class="btn circus-btn">🎲 Generar Bingo</button>
        </div>
    </form>

    @if(session('bingo_path'))
        <div class="mt-5 text-center">
            <h5 class="circus-subtitle">¡Tu bingo está listo! 🪄</h5>
            <a href="{{ session('bingo_path') }}" download class="btn circus-btn mt-2">⬇️ Descargar imagen</a>
            <div class="mt-3">
                <img src="{{ session('bingo_path') }}" alt="Bingo generado" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    @endif
</div>

{{-- Estilos personalizados --}}
<style>
    /* Fondo circense con gradiente */
    .circus-container {
        background: radial-gradient(circle at top left, #ff3cac, #784ba0, #2b86c5);
        border-radius: 20px;
        padding: 30px;
        color: #fff;
    }

    .circus-title {
        font-family: 'Comic Sans MS', cursive, sans-serif;
        font-size: 2.5rem;
        color: #ffe600;
        text-shadow: 2px 2px #000;
    }

    .circus-subtitle {
        font-family: 'Comic Sans MS', cursive, sans-serif;
        font-size: 1.3rem;
        color: #ffdd57;
        text-shadow: 1px 1px #222;
    }

    .circus-form {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(6px);
        border: 2px dashed #ffe600;
    }

    .circus-label {
        font-weight: bold;
        color: #fff;
        text-shadow: 1px 1px #000;
    }

    .circus-input {
        border: 2px solid #ffdd57;
        border-radius: 12px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .circus-input:focus {
        border-color: #ff3cac;
        box-shadow: 0 0 10px #ff3cac;
        transform: scale(1.02);
    }

    .circus-btn {
        background: linear-gradient(45deg, #ff3cac, #ffb347, #ffdd57);
        border: none;
        color: #000;
        font-weight: bold;
        padding: 12px 25px;
        border-radius: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .circus-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    }

    /* Responsividad */
    @media (max-width: 768px) {
        .circus-title {
            font-size: 1.8rem;
        }
        .circus-btn {
            width: 100%;
        }
    }
</style>
@endsection
