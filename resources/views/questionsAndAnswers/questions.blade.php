@extends('layouts.app')

@section('title', 'Questions and answers')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/questions.css') }}">
    @parent
@endsection

@section('scripts')
    @auth('web')
        <script src="{{ asset('js/textareaAutoScroll.js') }}" defer></script>
        <script src="{{ asset('js/questionsAndAnswers/createQuestion.js') }}" defer></script>
    @endauth
    <script src="{{ asset('js/questionsAndAnswers/question.js') }}" defer></script>
@endsection

@section('content')
    <section class="questions-and-answers">
        <h2 class="questions-and-answers__title">Questions and answers</h2>
        @auth('web')
            <form class="questions-and-answers__create-question create-question"
                  action="{{ route('createQuestion') }}"
                  method="POST">
                <input type="text"
                       name="title"
                       id="title"
                       class="create-question__input-title"
                       required
                       maxlength="200"
                       placeholder="Question title">
                <textarea name="description"
                          id="description"
                          placeholder="Question description"
                          maxlength="5000"
                          class="create-question__input-description"></textarea>
                <button id="create-question"
                        class="create-question__submit"
                        type="submit">
                    Create
                </button>
            </form>
        @endauth
        <div class="questions-and-answers__search search">
            <input type="text"
                   id="search-text"
                   name="search-text"
                   class="search__text"
                   placeholder="Search">
            <div class="search__only-my">
                <input type="checkbox" id="only-my" class="search__checkbox @guest('web') visibility-hidden @endguest">
                <label for="only-my" class="search__label @guest('web') visibility-hidden @endguest">Only mine</label>
            </div>
        </div>
        <div class="questions-and-answers__questions">
            @include("questionsAndAnswers.generateQuestions", [$questions])
        </div>
    </section>
@endsection
