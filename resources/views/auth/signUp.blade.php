@extends('layouts.app')

@section('title', 'Sign up')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/signUp.css') }}">
@endsection

@section('content')
    <section class="sign-up">
        <div class="sign-up__wrapper">
            <h2 class="sign-up__title">Sign up</h2>
            <form class="sign-up__form sign-up-form"
                  action="{{ route('registerProcess') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                @error('email')
                <p class="sign-up-form__error">{{ $message }}</p>
                @enderror
                <label class="sign-up-form__label" for="email-field">Email:</label>
                <input id="email-field"
                       class="sign-up-form__input-field"
                       type="email"
                       name="email"
                       placeholder="Enter email"
                       required
                       maxlength="320"
                       minlength="3">

                @error('login')
                <p class="sign-up-form__error">{{ $message }}</p>
                @enderror
                <label class="sign-up-form__label" for="login-field">Login:</label>
                <input id="login-field"
                       class="sign-up-form__input-field"
                       type="text" name="login"
                       placeholder="Enter login"
                       required
                       maxlength="50"
                       minlength="3">

                @error('password')
                <p class="sign-up-form__error">{{ $message }}</p>
                @enderror
                <label class="sign-up-form__label" for="password-field">Password:</label>
                <input id="password-field"
                       class="sign-up-form__input-field"
                       type="password"
                       name="password"
                       placeholder="Enter password"
                       required
                       minlength="6"
                       maxlength="100">

                <div class="sign-up-form__remember-me">
                    @error('rememberMe')
                    <p class="sign-up-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-up-form__label" for="remember-me-field">Remember me:</label>
                    <input id="remember-me-field"
                           class="sign-up-form__input-field sign-up-form__input-field--checkbox"
                           type="checkbox"
                           name="remember_me">
                </div>

                <details class="sign-up-form__more-input-fields more-input-fields">
                    <summary class="more-input-fields__title">Fill in more information</summary>

                    @error('name')
                    <p class="sign-up-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-up-form__label" for="name-field">Name:</label>
                    <input id="name-field"
                           class="sign-up-form__input-field"
                           type="text"
                           name="name"
                           placeholder="Enter your name"
                           maxlength="200">

                    @error('date_of_birthday')
                    <p class="sign-up-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-up-form__label" for="date-of-birthday-field">Date of birth:</label>
                    <input id="date-of-birthday-field"
                           class="sign-up-form__input-field sign-up-form__input-date"
                           type="date"
                           name="date_of_birthday"
                           min="1900-01-01"
                           max="{{ date('Y-m-d') }}">

                    @error('avatar')
                    <p class="sign-up-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-up-form__label" for="avatar-field">Avatar:</label>
                    <input id="avatar-field"
                           class="sign-up-form__input-field sign-up-form__input-file"
                           type="file"
                           name="avatar"
                           accept="image/*">

                    @error('about_me')
                    <p class="sign-up-form__error">{{ $message }}</p>
                    @enderror
                    <label class="sign-up-form__label" for="about-me-field">About you:</label>
                    <textarea id="about-me-field"
                              class="sign-up-form__input-field sign-up-form__input-textarea"
                              name="about_me"
                              maxlength="2000"
                              placeholder="Write some information about yourself"></textarea>

                </details>

                <form-button class="sign-up-form__do-register" type="submit">Sign up</form-button>
            </form>
            <table class="sign-up__additional-links">
                <tr class="additional-link sign-up__sign-in">
                    <th class="additional-link__label">Already have an account?</th>
                    <td class="additional-link__link">
                        <a class="additional-link__link" href="{{ route('login') }}">Sign in</a>
                    </td>
                </tr>
            </table>
        </div>
    </section>
@endsection
