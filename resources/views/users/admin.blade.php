@extends('layouts.app')

@section('title', 'Admin panel')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('js/admin.js') }}" defer></script>
@endsection

@section('content')
    <section class="admin">
        <h2 class="admin__title">Admin panel</h2>
        <div class="admin__search search">
            <input type="text"
                   id="search-text"
                   name="search-text"
                   class="search__field"
                   placeholder="Search">
        </div>
        <div class="admin__users users">
            @include("users.generateUsers", [$users])
        </div>
    </section>
@endsection
