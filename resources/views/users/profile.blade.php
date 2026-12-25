@extends('layouts.app')

@section('title', $user->login)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')

    <section id="profile" class="profile">
        <div class="profile__general-information">
            <h2 class="profile__title">
                @if($isOwnProfile)
                    Your profile
                @else
                    Profile {{ $user->login }}
                @endif
            </h2>
        </div>
        <div class="profile__wrapper">
            <img class="profile__avatar"
                 src="{{ asset('storage/images/users/avatars/' . $user->avatar) }}"
                 alt="Avatar of user {{ $user->login }}">
            <table class="profile__info-wrapper">
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Login:</th>
                    <td class="profile__field-information">{{ $user->login }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Email:</th>
                    <td class="profile__field-information">{{ $user->email }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Name:</th>
                    <td class="profile__field-information">{{ $user->name }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Date of birth:</th>
                    <td class="profile__field-information">{{ $user->date_of_birthday }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">About you:</th>
                    <td class="profile__field-information">{{ $user->about_me }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Registration date:</th>
                    <td class="profile__field-information">{{ $user->created_at }}</td>
                </tr>
                <tr class="profile__info-block">
                    <th class="profile__name-of-field-information">Last updated:</th>
                    <td class="profile__field-information">{{ $user->updated_at }}</td>
                </tr>
            </table>
        </div>
        @if($isOwnProfile)
            <div class="profile__additional-abilities additional-abilities">
                <button-with-modal-window class="additional-abilities__button"
                                          button-text="Change password"
                                          title="Changing password">
                    <password-changer class="password-changer"
                                      link="{{ route('changePassword') }}"
                                      id="{{ $user->id }}">
                    </password-changer>
                </button-with-modal-window>

                <button-with-modal-window class="additional-abilities__button"
                                          button-text="Edit profile"
                                          title="Editing profile">
                    <profile-editor class="profile-editor"
                                    link="{{ route('editProfile') }}"
                                    user="{{ $user }}">
                    </profile-editor>
                </button-with-modal-window>
                <button-with-modal-window class="additional-abilities__button"
                                          button-text="Delete account"
                                          title="Deleting account">
                    <delete-confirmation class="user-deleter"
                                         link="{{ route('deleteUser') }}"
                                         id="{{ $user->id }}">
                    </delete-confirmation>
                </button-with-modal-window>
            </div>
        @endif
    </section>
@endsection