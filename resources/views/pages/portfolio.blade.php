@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
    <h1>My Portfolio</h1>

    <div class="portfolio-grid">
        <div class="card">
            <img src="{{ asset('images/project1.png') }}" alt="Project 1">
            <h3>Sertifikat 1</h3>
            <p>Social Media Strategy.</p>
            <p>Sertifikat ini diberikan oleh MySkill.id setelah saya menyelesaikan kursus Social Media Strategy.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/project2.png') }}" alt="Project 2">
            <h3>Sertifikat 2</h3>
            <p>CSS Selector.</p>
            <p>Sertifikat ini diberikan oleh MySkill.id setelah saya menyelesaikan kursus CSS Selector.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/project3.png') }}" alt="Project 3">
            <h3>Sertifikat 3</h3>
            <p>Social Media Planning.</p>
            <p>Sertifikat ini diberikan oleh MySkill.id setelah saya menyelesaikan kursus Social Media Planning.</p>
        </div>

        <div class="card">
            <img src="{{ asset('images/project4.png') }}" alt="Project 4">
            <h3>Sertifikat 4</h3>
            <p>Psychology in Copywriting.</p>
            <p>Sertifikat ini diberikan oleh MySkill.id setelah saya menyelesaikan kursus Psychology in Copywriting.</p>
        </div>
    </div>
@endsection
