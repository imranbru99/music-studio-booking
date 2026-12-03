@extends('layouts.app')
@section('title', 'Maplehall')
@section('meta_description', 'Maplehall keeps Music Studio Booking on one screen so a local business team in Lagos can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Local business</p>
<h1>Music Studio Booking</h1>
<p>Maplehall keeps Music Studio Booking on one screen so a local business team in Lagos can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Maplehall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Maplehall keeps</h2>
<p class="lede">These six books are the operating record for Music Studio Booking. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Music Studio Booking</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Music Studio Booking</h3><p>Account, Contact, Handler, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Maplehall</h3><p>Currency, Late fee, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Station, Skill, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Music Studio Booking</h3><p>Ships from, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Maplehall</h3><p>Location, Follow up, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Maplehall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@music-studio-booking.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@music-studio-booking.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
