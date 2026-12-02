<div class="white-box" style="margin-bottom: 24px;">
    <h3 style="margin-bottom: 8px;">{{ $user->name }}</h3>
    <p style="line-height: 1.9;">
        Електронна пошта: {{ $user->email }}<br>
        Ролі:
        @forelse ($user->getRoleNames() as $role)
            <span class="tag">{{ $role }}</span>
        @empty
            —
        @endforelse
        <br>
        Зареєстровано: {{ $user->created_at?->format('d.m.Y') }}
    </p>
    <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">Редагувати профіль</a>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif