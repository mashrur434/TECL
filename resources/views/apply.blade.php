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


<section class="mb-3" >

<div class="container mt-2 ">

    <h2>Submit Application</h2>

    <form action="{{ route('apply.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Address</label>

            <textarea name="address"
                      class="form-control"
                      required></textarea>
        </div>

        <div class="mb-3">
            <label>Upload PDF</label>

            <input type="file"
                   name="pdf_file"
                   accept=".pdf"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
    <label>Email</label>

    <input type="email"
           name="email"
           class="form-control"
           required>
</div>

        <button type="submit"
                class="btn btn-primary">
            Submit
        </button>

    </form>

</div>
</section>

@endsection