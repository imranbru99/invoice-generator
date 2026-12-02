@extends('layouts.app')

@section('title', 'Invoicecard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Invoicecard</h1>
        <p>Invoicecard drafts an invoice: the client, the number, the total, and whether it was sent.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Invoices</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Invoice Generator record.</li><li><strong>Number</strong> — stored on each Invoice Generator record.</li><li><strong>Total</strong> — stored on each Invoice Generator record.</li><li><strong>Sent</strong> — stored on each Invoice Generator record.</li></ul>
    </div>
</section>
@endsection
