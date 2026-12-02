@extends('layouts.app')
@section('title', 'Vividdesk')
@section('meta_description', 'Approval Food at Vividdesk is how a Medellin kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Restaurant</p>
<h1>Approval Food</h1>
<p>Approval Food at Vividdesk is how a Medellin kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividdesk keeps</h2>
<p class="lede">These six books are the operating record for Approval Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Food</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Food</h3><p>Guest, Favourite dish, Usual covers, Contact</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividdesk</h3><p>Money record, Paid, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Person, Active, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Food</h3><p>Item, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividdesk</h3><p>Owner, What happened, File reference, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
