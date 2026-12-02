@extends('layouts.app')

@section('title', 'Staffbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Staffbook</h1>
        <p>Staffbook is a person, a role, a desk, and the day they joined.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Directory</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Employee Directory record.</li><li><strong>Role</strong> — stored on each Employee Directory record.</li><li><strong>Desk</strong> — stored on each Employee Directory record.</li><li><strong>Joined</strong> — stored on each Employee Directory record.</li></ul>
    </div>
</section>
@endsection
