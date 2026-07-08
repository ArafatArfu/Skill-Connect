@extends('layouts.app')

@section('title', 'SkillConnect - Home')

@section('content')
    @include('pages.sections.hero')

    @include('pages.sections.stats')

    @include('pages.sections.featured-programs')

    @include('pages.sections.courses')

    @include('pages.sections.volunteer-cta')

    @include('pages.modals.auth-modal')
@endsection
