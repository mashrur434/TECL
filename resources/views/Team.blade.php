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

    <div style="display:flex; gap:30px; align-items:flex-start;">

        <!-- LEFT SIDEBAR -->
        <div style="width:25%;">

            <div class="filter-sidebar p-3 bg-white shadow-sm rounded">

                <h5 class="fw-bold mb-3">Members Filter</h5>

                <form method="GET" action="{{ route('Team') }}">

                    <div class="form-check mb-2">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="member"
                            value=""
                            id="all"
                            {{ request('member') == '' ? 'checked' : '' }}
                            onchange="this.form.submit()"
                        >

                        <label class="form-check-label" for="all">
                            All Members
                        </label>
                    </div>

                    @foreach($members as $member)

                        <div class="form-check mb-2 d-flex align-items-center">

                            <input
                                class="form-check-input me-2"
                                type="radio"
                                name="member"
                                value="{{ $member->id }}"
                                id="member-{{ $member->id }}"
                                {{ request('member') == $member->id ? 'checked' : '' }}
                                onchange="this.form.submit()"
                            >

                            <label
                                class="form-check-label"
                                for="member-{{ $member->id }}"
                            >
                                {{ $member->name }}
                            </label>

                        </div>

                    @endforeach

                </form>

            </div>

        </div>

        <!-- RIGHT CONTENT -->
        <div style="width:75%;">

            <div style="display:flex; flex-wrap:wrap; gap:10px;">

                @forelse($teams as $team)

                    <div style="width:250px;">

                        <div class="card h-100 shadow-sm border-0">

                            <a href="{{ route('teams.show', $team->id) }}"
                               class="text-decoration-none text-dark">

                                <img
                                    src="{{ asset('storage/' . $team->image) }}"
                                    class="card-img-top">
                                   
                                

                                <div class="card-body">

                                    <span class="badge bg-primary">
                                        {{ optional($team->member)->name }}
                                    </span>

                                    <p class="text-muted mb-0">
                                        {{ $team->name }}
                                    </p>

                                    {{-- <p class="text-muted mb-0">
                                        {{ $team->designation }}
                                    </p> --}}

                                </div>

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
                {{ $teams->withQueryString()->links() }}
            </div>

        </div>

    </div>

</section>



@endsection