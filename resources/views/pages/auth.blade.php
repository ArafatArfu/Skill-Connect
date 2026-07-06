@extends('layouts.app')

@section('title', 'SkillConnect - Auth')

@section('content')
    @include('pages.modals.auth-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            openAuthModal();
        });
    </script>
@endsection
