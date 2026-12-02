@extends('layouts.app')

@section('title', 'Progresspage')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Progresspage</h1>
        <p>Progresspage is a dated note about what moved, what stuck, and the number you care about.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Journal</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Progress Journal record.</li><li><strong>Moved</strong> — stored on each Progress Journal record.</li><li><strong>Stuck</strong> — stored on each Progress Journal record.</li><li><strong>Number</strong> — stored on each Progress Journal record.</li></ul>
    </div>
</section>
@endsection
