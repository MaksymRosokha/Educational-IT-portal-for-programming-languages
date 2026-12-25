@section('styles')
    @parent
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
@endsection

<div class="header">
    <nav class="header__container">
        <div class="info">
            <a class="info__link" href="{{ route('main') }}">
                <img class="info__logo" src="{{ asset('storage/images/icon.png') }}" alt="Logo">
            </a>
            <a class="info__link" href="{{ route('main') }}">
                <h1 class="info__title">@lang('partials/header.title')</h1>
            </a>
        </div>
        <div class="references">
            @if( !isset($isMainPage) || $isMainPage === false)
                <a class="references__link" href="{{ route('main') }}">@lang('partials/header.main')</a>
            @endif

            <a class="references__link"
               href="{{ route('questions') }}">@lang('partials/header.questions_and_answers')</a>

            @guest('web')
                <a class="references__link" href="{{ route('login') }}">@lang('partials/header.sign_in')</a>
                <a class="references__link" href="{{ route('signUp') }}">@lang('partials/header.sign_up')</a>
            @endguest

            @auth('web')
                <a class="references__link"
                   href="{{ route('user', auth('web')->user()->login) }}">@lang('partials/header.profile')</a>

                @if(auth('web')->user()->admin === 1)
                    <a class="references__link" href="{{ route('admin') }}">@lang('partials/header.admin_panel')</a>
                @endif

                <a class="references__link" href="{{ route('logout') }}">@lang('partials/header.log_out')</a>
            @endauth
        </div>
    </nav>
</div>
