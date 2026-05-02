@if(auth()->user()?->profile_picture)
    <img
        src="{{ asset('storage/' . auth()->user()->profile_picture) }}"
        alt="{{ auth()->user()->name }}"
        style="width:18px;height:18px;border-radius:50%;object-fit:cover;flex-shrink:0;"
    >
@else
    <i class="fas fa-user-circle"></i>
@endif
