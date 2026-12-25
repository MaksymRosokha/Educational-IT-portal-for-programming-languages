@extends('layouts.app')

@section('title', 'Your account is blocked')

@section('meta_tags')
    <meta http-equiv="refresh" content="120; {{ route('main') }}">
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/blocked_user.css') }}">
@endsection

@section('content')
    <div class="blocked-user">
        @if($user->blocked_until !== null)
        <h3 class="blocked-user__title">Your account is blocked</h3>
        <p class="blocked-user__text">
            Your account <strong class="blocked-user__text--important">{{ $user->login }}</strong>
            is blocked until <strong class="blocked-user__text--important">{{ $user->blocked_until }}</strong>.
        </p>
        <p class="blocked-user__text">
            All changes you make will not be saved.
        </p>
        <p class="blocked-user__text">
            You can use the account as an unregistered user until the block expires.
        </p>
        @else
            <h3 class="blocked-user__title">Your account is active</h3>
        @endif
    </div>
@endsection
