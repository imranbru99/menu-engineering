@extends('layouts.app')
@section('title', 'Northdesk')
@section('meta_description', 'Open Northdesk when the kitchen in Sao Paulo needs Menu Engineering handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Restaurant</p>
<h1>Menu Engineering</h1>
<p>Open Northdesk when the kitchen in Sao Paulo needs Menu Engineering handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northdesk keeps</h2>
<p class="lede">These six books are the operating record for Menu Engineering. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Menu Engineering</h3><p>Dish, Course, Menu price, Recipe note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Menu Engineering</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northdesk</h3><p>Money record, Due, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Hourly rate, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Menu Engineering</h3><p>Supplier, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northdesk</h3><p>Entry, Location, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@menu-engineering.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@menu-engineering.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
