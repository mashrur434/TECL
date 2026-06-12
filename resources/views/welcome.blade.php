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

<ul class="menu">

<li><a href="#home">Home</a></li>

<li>
<a href="#aboutus">About Us</a>
<ul class="dropdown">
<li><a href="#">About Company</a></li>
<li><a href="{{ route('Team') }}">Team</a></li>
<li><a href="{{ route('apply.create') }}">Career</a></li>
</ul>
</li>

<li>
<a href="#services">Services</a>

<ul class="dropdown">

<li>
<a href="#">Civil ▸</a>
<ul class="dropdown">
<li><a href="#">Design & Consultancy</a></li>
<li><a href="#">Construction</a></li>
<li><a href="#">Project Management</a></li>
<li><a href="#">Maintenance</a></li>
</ul>
</li>

<li>
<a href="#">Electrical ▸</a>
<ul class="dropdown">
<li><a href="#">Power Distribution</a></li>
<li><a href="#">Substation</a></li>
<li><a href="#">Solar System</a></li>
<li><a href="#">Maintenance</a></li>
</ul>
</li>

<li>
<a href="#">Fire Protection ▸</a>
<ul class="dropdown">
<li><a href="#">Fire Detection</a></li>
<li><a href="#">Fire Alarm</a></li>
<li><a href="#">Suppression System</a></li>
<li><a href="#">Hydrant & Standpipe</a></li>
</ul>
</li>

</ul>
</li>

<li><a href="#projects">Projects</a></li>

<li><a href="#">Products</a></li>

<li>
<a href="#">Media</a>
<ul class="dropdown">
<li><a href="{{ route('gallery.media') }}">Gallery</a></li>
<li><a href="#">News</a></li>
<li><a href="#">Notice Board</a></li>
</ul>
</li>



<li><a href="#contact">Contact Us</a></li>

</ul>

</div>

</header>

<section class="slider" id="home">

<div class="slide">
<div class="slide-content">
<h1>Engineering Excellence</h1>
<p>Innovative solutions for Civil, Electrical and Fire Protection projects.</p>
</div>
</div>

<div class="slide">
<div class="slide-content">
<h1>Building The Future</h1>
<p>Reliable infrastructure development with modern technology.</p>
</div>
</div>

<div class="slide">
<div class="slide-content">
<h1>Safety First</h1>
<p>Advanced Fire Detection and Protection Systems.</p>
</div>
</div>

<div class="slide">
<div class="slide-content">
<h1>Trusted Engineering Partner</h1>
<p>Quality, commitment and professional project execution.</p>
</div>
</div>

</section>

<section id="aboutus" class="slider">

<div class="section-title">
<h2>About TEDL</h2>
</div>

<div class="about">

<img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab">

<div>
<h3>Township Engineering Development Limited</h3>
<br>
<p>
TEDL is a professional engineering company providing Civil,
Electrical and Fire Protection solutions. We are committed
to delivering quality services, innovative engineering
designs and reliable project execution for industrial,
commercial and residential sectors.
</p>
</div>

</div>

</section>

<section id="services" class="slider">

<div class="section-title">
<h2>Our Services</h2>
</div>

<div class="services">

<div class="card">
<h3>Civil Engineering</h3>
<p>Construction, Consultancy, Design and Project Management Services.</p>
</div>

<div class="card">
<h3>Electrical Engineering</h3>
<p>Electrical Distribution, Substation, Solar and Maintenance Solutions.</p>
</div>

<div class="card">
<h3>Fire Protection</h3>
<p>Fire Detection, Fire Alarm, Hydrant, Suppression and Safety Systems.</p>
</div>

</div>

</section>

<section id="projects" class="slider">

<div class="section-title">
<h2>Featured Projects</h2>
</div>

<div class="projects">

<img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd">

<img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952">

<img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780">

</div>

</section>

<section id="contact" class="slider">

<div class="section-title">
<h2>Contact Us</h2>
</div>

<div class="contact">

<div>

<h3>Corporate Office</h3>
<br>

<p>Township Engineering Development Limited (TEDL)</p>

<p>Address: Your Office Address Here</p>

<p>Email: yourmail@tedl.com</p>

<p>Phone: +8801XXXXXXXXX</p>

</div>

<div>

<form>

<input type="text" placeholder="Your Name">

<input type="email" placeholder="Email Address">

<input type="text" placeholder="Phone Number">

<textarea rows="5" placeholder="Message"></textarea>

<button type="submit">Send Message</button>

</form>

</div>

</div>

</section>

@endsection

