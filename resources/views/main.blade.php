@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
@endsection

@section('content')
    <section class="main">
        @if(session('deleteUserResult'))
            <div class="main__alert alert alert-success">
                {{ session('deleteUserResult') }}
            </div>
        @endif
        <h2 class="main__title">@lang('main.title')</h2>

        <section class="main__about-project about-project">
            <h3 class="about-project__title">@lang('main.about_project.title')</h3>
            <div class="about-project__content">
                <img src="{{ asset('storage/images/main/About the project.png') }}"
                     alt="@lang('main.about_project.not_found_image')"
                     class="about-project__image">
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_1')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_2')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_3')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_4')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_5')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_6')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_7')</p>
                <p class="about-project__paragraph">@lang('main.about_project.paragraph_8')</p>
            </div>
        </section>

        <section class="main__programming-languages programming-languages">
            <h3 class="programming-languages__title">@lang('main.programming_languages.title')</h3>
            @if($isAdmin)
                <admin-panel title="@lang('main.programming_languages.title')"
                             class="programming-languages__admin-panel admin-panel">
                    <button-with-modal-window button-text="@lang('main.programming_languages.admin_panel.create.name')"
                                              title="@lang('main.programming_languages.admin_panel.create.title')"
                                              class="admin-panel__button">
                        <programming-language-creator link="{{ route('createProgrammingLanguage') }}">
                        </programming-language-creator>
                    </button-with-modal-window>
                </admin-panel>
            @endif

            @if(session('result'))
                <div class="main__alert alert alert-success">
                    {{ session('result') }}
                </div>
            @endif

            <ol class="programming-languages__list">
                @foreach($programmingLanguages as $programmingLanguage)
                    <li class="programming-language__content">
                        <a class="programming-language__link"
                           href="{{ route('programming_language', $programmingLanguage->id) }}"
                           title="{{ $programmingLanguage->name }}">
                            <img class="programming-language__logo"
                                 src="{{ asset('storage/images/programmingLanguages/logos/' . $programmingLanguage->logo) }}"
                                 alt="@lang('main.programming_languages.not_found_image') {{ $programmingLanguage->name }}">
                            <h3 class="programming-language__name">
                                {{ $programmingLanguage->name }}
                            </h3>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>
        <section class="main__statistics statistics">
            <h3 class="statistics__title">@lang('main.statistics.title')</h3>
            <div class="statistics__items">
                <div class="statistics__item">
                    <span class="statistics__item-name">@lang('main.statistics.programming_languages')</span>
                    <span class="statistics__item-value">{{ $statistics['programmingLanguages'] }}</span>
                </div>
                <div class="statistics__item">
                    <span class="statistics__item-name">@lang('main.statistics.programs')</span>
                    <span class="statistics__item-value">{{ $statistics['programs'] }}</span>
                </div>
                <div class="statistics__item">
                    <span class="statistics__item-name">@lang('main.statistics.lessons')</span>
                    <span class="statistics__item-value">{{ $statistics['lessons'] }}</span>
                </div>
                <div class="statistics__item">
                    <span class="statistics__item-name">@lang('main.statistics.users')</span>
                    <span class="statistics__item-value">{{ $statistics['users'] }}</span>
                </div>
            </div>
        </section>
    </section>
@endsection