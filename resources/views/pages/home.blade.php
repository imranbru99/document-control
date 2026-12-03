@extends('layouts.app')
@section('title', 'Fablehouse')
@section('meta_description', 'Manila is where Fablehouse put Document Control. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Manufacturing</p>
<h1>Document Control</h1>
<p>Manila is where Fablehouse put Document Control. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fablehouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fablehouse keeps</h2>
<p class="lede">These six books are the operating record for Document Control. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Document Control</h3><p>Work order, Batch, Good quantity, Plant note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Document Control</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fablehouse</h3><p>Payer, Issued, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Role title, Shift, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Document Control</h3><p>Item, Supplier SKU, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fablehouse</h3><p>Owner, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fablehouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@document-control.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@document-control.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
