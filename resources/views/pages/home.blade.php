@extends('layouts.app')

@section('title', 'Splitwatch')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Splitwatch</h1>
        <p>Splitwatch stores a timed effort with a label, the seconds, and the split note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Splits</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Stopwatch record.</li><li><strong>Seconds</strong> — stored on each Stopwatch record.</li><li><strong>Date</strong> — stored on each Stopwatch record.</li><li><strong>Split</strong> — stored on each Stopwatch record.</li></ul>
    </div>
</section>
@endsection
