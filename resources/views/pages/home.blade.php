@extends('layouts.app')

@section('title', 'Scanstock')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Scanstock</h1>
        <p>Scanstock logs a barcode, the item it matched, and the count you confirmed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Scans</a>
        </div>
        <ul><li><strong>Code</strong> — stored on each Barcode Scanner record.</li><li><strong>Item</strong> — stored on each Barcode Scanner record.</li><li><strong>Count</strong> — stored on each Barcode Scanner record.</li><li><strong>Confirmed</strong> — stored on each Barcode Scanner record.</li></ul>
    </div>
</section>
@endsection
