@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('assets/images/' . $buku->image) }}" 
                     alt="{{ $buku->title }}" 
                     class="img-fluid rounded-start" 
                     style="height: 100%; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h2 class="card-title">{{ $buku->title }}</h2>
                    <p><strong>Penulis:</strong> {{ $buku->author }}</p>
                    <p><strong>Genre:</strong> {{ $buku->genre }}</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($buku->price, 0, ',', '.') }}</p>

                    @if($buku->summary)
                    <p class="mt-3"><strong>Ringkasan:</strong></p>
                    <p>{{ $buku->summary }}</p>
                    @endif

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary mt-3">
                        Kembali ke Daftar Buku
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
