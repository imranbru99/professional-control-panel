@extends('layouts.app')
@section('title', 'Driftgate')
@section('meta_description', 'Accra is where Driftgate put Professional Control Panel. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Professional services</p>
<h1>Professional Control Panel</h1>
<p>Accra is where Driftgate put Professional Control Panel. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftgate keeps</h2>
<p class="lede">These six books are the operating record for Professional Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Control Panel</h3><p>Matter, Opened, Hours, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Control Panel</h3><p>Account, Contact, Reference, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftgate</h3><p>Money record, Money state, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Role title, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Control Panel</h3><p>Item, Supplier SKU, Pack quantity, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftgate</h3><p>Location, Severity, File reference, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
