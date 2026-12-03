@extends('layouts.app')
@section('title', 'Grovehall')
@section('meta_description', 'Grovehall keeps Catering Extra on one screen so a local business team in Sao Paulo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Local business</p>
<h1>Catering Extra</h1>
<p>Grovehall keeps Catering Extra on one screen so a local business team in Sao Paulo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovehall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovehall keeps</h2>
<p class="lede">These six books are the operating record for Catering Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Catering Extra</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Catering Extra</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovehall</h3><p>Currency, Late fee, Approved, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Phone, Hours this week, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Catering Extra</h3><p>Supplier contact, Contract until, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovehall</h3><p>Witness, File reference, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovehall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@catering-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@catering-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
