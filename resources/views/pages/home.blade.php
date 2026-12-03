@extends('layouts.app')
@section('title', 'Lumenfield')
@section('meta_description', 'Medellin is where Lumenfield put Social Media Agency. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Professional services</p>
<h1>Social Media Agency</h1>
<p>Medellin is where Lumenfield put Social Media Agency. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenfield keeps</h2>
<p class="lede">These six books are the operating record for Social Media Agency. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Social Media Agency</h3><p>Matter, Opened, Hours, Billable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Social Media Agency</h3><p>Account, Contact, Owner, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenfield</h3><p>Payer, Issued, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Role title, Shift, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Social Media Agency</h3><p>Item, Supplier SKU, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenfield</h3><p>Owner, Location, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@social-media-agency.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@social-media-agency.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
