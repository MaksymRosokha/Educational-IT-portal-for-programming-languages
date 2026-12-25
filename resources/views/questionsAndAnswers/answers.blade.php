@extends('layouts.app')

@section('title', 'Questions and answers')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/answers.css') }}">
    @parent
@endsection

@section('scripts')
    @auth('web')
        <script src="{{ asset('js/textareaAutoScroll.js') }}" defer></script>
        <script src="{{ asset('js/questionsAndAnswers/createAnswer.js') }}" defer></script>
    @endauth
    <script src="{{ asset('js/questionsAndAnswers/answer.js') }}" defer></script>
@endsection

@section('content')
    <section class="answers-to-questions">
        <div class="answers-to-questions__question question">
            <h2 class="question__title" data-question-id="{{ $question->id }}">{{ $question->title }}</h2>
            <div class="question__author">
                @include('users.author', ['user' => $question->user])
            </div>
            <pre class="question__description">{{ $question->description }}</pre>
            <div class="question__additional-info additional-info">
                <span class="additional-info__date additional-info__date--date-of-creating">
                    Created: {{ $question->created_at }}
                </span>
                @if($question->created_at != $question->updated_at)
                    <span class="additional-info__date additional-info__date--date-of-editing">
                        Edited: {{ $question->updated_at }}
                    </span>
                @endif
            </div>
            @auth('web')
                <div class="question__additional-abilities additional-abilities">
                    @if($question->user->id === auth()->user()->id)
                        <button-with-modal-window class="additional-abilities__button"
                                                  button-text="Edit"
                                                  title="Editing">
                            <question-updater link="{{ route('updateQuestion') }}"
                                              question="{{ $question }}">
                            </question-updater>
                        </button-with-modal-window>
                    @endif
                    @if($question->user->id === auth()->user()->id || auth()->user()->admin === 1)
                        <button-with-modal-window class="additional-abilities__button"
                                                  button-text="Delete"
                                                  title="Deleting">
                            <delete-confirmation link="{{ route('deleteQuestion') }}"
                                                 id="{{ $question->id }}">
                            </delete-confirmation>
                        </button-with-modal-window>
                    @endif
                </div>
            @endauth
        </div>
        @auth('web')
            <form class="answers-to-questions__create-answer create-answer"
                  action="{{ route('createAnswer') }}"
                  method="POST">
            <textarea name="text"
                      id="text"
                      placeholder="Write an answer"
                      class="create-answer__input-text"
                      maxlength="5000"
                      required></textarea>
                <button id="create-answer"
                        class="create-answer__submit"
                        type="submit">
                    Reply
                </button>
            </form>
        @endauth

        <div class="answers-to-questions__search search">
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

        <div class="answers-to-questions__answers answers">
            @include("questionsAndAnswers.generateAnswers", [$answers])
        </div>
    </section>
@endsection
