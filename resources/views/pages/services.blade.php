@extends('layouts.app')
@section('title', 'Shipment Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For transport in Bangkok, Brightline uses Shipment Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Shipment Tracker</h3><p>Waybill, Consignee, Departed, Lane</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Shipment Tracker</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightline</h3><p>Currency, Approved, Money note, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Shipment Tracker</h3><p>Supplier, Item, Supplier SKU, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightline</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
@endsection
