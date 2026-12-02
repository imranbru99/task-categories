@extends('layouts.app')

@section('title', 'Tagtasks')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Tagtasks</h1>
        <p>Tagtasks files a task under a category you name, with a color word and a default flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Tags</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Task Categories record.</li><li><strong>Category</strong> — stored on each Task Categories record.</li><li><strong>Color word</strong> — stored on each Task Categories record.</li><li><strong>Default category</strong> — stored on each Task Categories record.</li><li><strong>Filing rule</strong> — stored on each Task Categories record.</li></ul>
    </div>
</section>
@endsection
