<x-layouts.app title="Login">
    <h1>Login</h1>

    @if (session('success')) <p>{{ session('success') }}</p> @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button type="submit">Login</button>
    </form>
</x-layouts.app>