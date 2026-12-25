@if(count($users) == 0)
    <span class="users__not-found">No users found</span>
@else
    @foreach($users as $user)
        <div class="users__user user">
            <div class="user__avatar avatar">
                <img class="avatar__image"
                     src="{{ asset('storage/images/users/avatars/' . $user->avatar) }}"
                     alt="Avatar of user {{ $user->login }}">
            </div>
            <table class="user__text-info">
                <tr class="user__info-block">
                    <th class="user__name-of-info">Id:</th>
                    <td class="user__info">{{ $user->id }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">Email:</th>
                    <td class="user__info">{{ $user->email }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">Login:</th>
                    <td class="user__info">{{ $user->login }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">Name:</th>
                    <td class="user__info">{{ $user->name }}</td>
                </tr>
                @if(!empty($user->blocked_until))
                    <tr class="user__info-block">
                        <th class="user__name-of-info">Blocked until:</th>
                        <td class="user__info">{{ $user->blocked_until }}</td>
                    </tr>
                @endif
                <tr class="user__info-block">
                    <th class="user__name-of-info">Date of birth:</th>
                    <td class="user__info">{{ $user->date_of_birthday }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">About the user:</th>
                    <td class="user__info">{{ $user->about_me }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">Created at:</th>
                    <td class="user__info">{{ $user->created_at }}</td>
                </tr>
                <tr class="user__info-block">
                    <th class="user__name-of-info">Updated at:</th>
                    <td class="user__info">{{ $user->updated_at }}</td>
                </tr>
            </table>

            <div class="user__additional-abilities additional-abilities">
                <div class="additional-abilities__ability view-profile">
                    <a href="{{ route('user', ['login' => $user->login]) }}" class="view-profile__link">
                        View profile
                    </a>
                </div>
                <div class="additional-abilities__ability role">
                    <label class="role__name">Role:</label>
                    <select data-user-id="{{ $user->id }}" class="role__selector" name="role">
                        <option class="role__point" value="user">
                            User
                        </option>
                        <option class="role__point" value="admin" @if($user->admin === 1) selected @endif>
                            Administrator
                        </option>
                    </select>
                </div>
                <button class="additional-abilities__ability block-user-button" data-user="{{ $user->id }}">
                    Block
                    <span id="block-user-modal-window-{{ $user->id }}"></span>
                </button>
                @if($user->blocked_until !== null)
                    <button class="additional-abilities__ability unlock-user-button" data-user="{{ $user->id }}">
                        Unblock
                        <span id="unlock-user-modal-window-{{ $user->id }}"></span>
                    </button>
                @endif
                <button class="additional-abilities__ability delete-user-button" data-user="{{ $user->id }}">
                    Delete
                    <span id="delete-user-modal-window-{{ $user->id }}"></span>
                </button>
            </div>
        </div>
    @endforeach
@endif
@if(count($users) !== $countOfUsers)
    <img src="{{ asset('storage/images/loader.gif') }}" alt="Loading..." class="users__loader">
@endif
