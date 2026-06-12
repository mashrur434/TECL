@extends('layouts.layout')

@section('title', 'Amazon')
@section('content')



<div class="topbar">
    <div>📧 yourmail@tedl.com</div>
    <div>📞 +8801XXXXXXXXX</div>
</div>

<header>
    <div class="navbar">
        <div class="logo">
            <a href="{{ route('welcome') }}">
    <img src="{{ asset('images/logo.jpeg') }}" alt="Logo">
</a>

            <div class="logo-text">
                <h2>TEDL</h2>
                <p>Township Engineering Development Limited</p>
            </div>
        </div>
    </div>
</header>

<section class="container mt-4">
    <div style="width:100%;">

            <div style="display:flex; flex-wrap:wrap; gap:30px;">

                @forelse($medias as $media)

                    <div style="width:350px;">

                        <div class="card h-100 shadow-sm border-0">

                            

                                <img
                                    src="{{ asset('storage/' . $media->image) }}"
                                    class="card-img-top">
                                   
                                

                               

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info">
                            No team members found.
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="mt-4">
                {{ $medias->withQueryString()->links() }}
            </div>

        </div>

        </section>