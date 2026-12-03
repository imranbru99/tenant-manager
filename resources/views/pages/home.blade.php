@extends('layouts.app')
@section('title', 'Harbortable')
@section('meta_description', 'In Addis Ababa, Harbortable runs Tenant Manager as the daily book of the portfolio, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Real estate</p>
<h1>Tenant Manager</h1>
<p>In Addis Ababa, Harbortable runs Tenant Manager as the daily book of the portfolio, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harbortable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harbortable keeps</h2>
<p class="lede">These six books are the operating record for Tenant Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tenant Manager</h3><p>Lease, Tenant, Due day, Lease note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tenant Manager</h3><p>Account, Contact, Customer since, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harbortable</h3><p>Currency, Late fee, Money note, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Phone, Hired, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tenant Manager</h3><p>Ships from, Tax number, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harbortable</h3><p>Location, What happened, Witness, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harbortable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tenant-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tenant-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
