@extends('layouts.app')
@section('title', 'Brightline')
@section('meta_description', 'For transport in Bangkok, Brightline uses Shipment Tracker instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Transport</p>
<h1>Shipment Tracker</h1>
<p>For transport in Bangkok, Brightline uses Shipment Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightline keeps</h2>
<p class="lede">These six books are the operating record for Shipment Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Shipment Tracker</h3><p>Waybill, Consignee, Departed, Lane</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Shipment Tracker</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightline</h3><p>Currency, Approved, Money note, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Shipment Tracker</h3><p>Supplier, Item, Supplier SKU, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightline</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@shipment-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@shipment-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
