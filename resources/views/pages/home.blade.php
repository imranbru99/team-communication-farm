@extends('layouts.app')
@section('title', 'Kindredpost')
@section('meta_description', 'Amsterdam is where Kindredpost put Team Communication Farm. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Agriculture</p>
<h1>Team Communication Farm</h1>
<p>Amsterdam is where Kindredpost put Team Communication Farm. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredpost keeps</h2>
<p class="lede">These six books are the operating record for Team Communication Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Team Communication Farm</h3><p>Field, Crop or herd, Irrigated, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Team Communication Farm</h3><p>Account, Contact, Account note, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredpost</h3><p>Money record, Issued, Due, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Shift, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Team Communication Farm</h3><p>Supplier, Supplier SKU, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredpost</h3><p>Entry, Time, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@team-communication-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@team-communication-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
