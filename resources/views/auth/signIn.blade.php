@extends('layouts.app')

@section('title', 'Sign in')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/signIn.css') }}">
@endsection

@section('content')
    <section class="sign-in">
        <div class="sign-in__wrapper">
            <h2 class="sign-in__title">Sign in</h2>
            <form class="sign-in__form sign-in-form" action="{{ route('loginProcess') }}" method="POST">
                @csrf

                @error('email')
                <p class="sign-in-form__error">{{ $message }}</p>
                @enderror
                <label class="sign-in-form__label" for="email-field">Email:</label>
                <input id="email-field"
                       class="sign-in-form__input-field"
                       type="email"
                       name="email"
                       placeholder="Enter your email"
                       required
                       maxlength="320"
                       minlength="3">
                @error('password')
                <p class="sign-in-form__error">{{ $message }}</p>
                @enderror
                <label class="sign-in-form__label" for="password-field">Password:</label>
                <input id="password-field"
                       class="sign-in-form__input-field"
                       type="password"
                       name="password"
                       placeholder="Enter your password"
                       required
                       minlength="6"
                       maxlength="100">
                <div class="sign-in-form__remember-me">
                    @error('rememberMe')
                    <p class="sign-in-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-in-form__label" for="remember-me-field">Remember me:</label>
                    <input id="remember-me-field"
                           class="sign-in-form__input-field sign-in-form__input-field--checkbox"
                           type="checkbox"
                           name="remember_me">
                </div>

                <form-button class="sign-in-form__do-sign-in" type="submit">Sign in</form-button>
            </form>
            <table class="sign-in__additional-links">
                <tr class="additional-link sign-in__sign-up">
                    <th class="additional-link__label">Don't have an account?</th>
                    <td class="additional-link__link">
                        <a class="additional-link__link" href="{{ route('signUp') }}">Sign up</a>
                    </td>
                </tr>
            </table>
        </div>
    </section>
@endsection
