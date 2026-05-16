@extends("layouts.guest")

@section("title", " | Login")

@section("content")
<div class="text-center mb-8">
    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-2">Welcome Back</h1>
    <p class="text-on-surface-variant">Sign in to your SneakerID account</p>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-error-container border border-error/30 rounded-lg">
        <ul class="list-disc list-inside text-error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route("login") }}">
    @csrf

    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <label for="email" class="font-label-caps text-label-caps text-on-surface-variant">Email</label>
            <input id="email" name="email" type="email" value="{{ old("email") }}" required autofocus autocomplete="username" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter your email"/>
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="font-label-caps text-label-caps text-on-surface-variant">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter your password"/>
        </div>

        <div class="flex items-center justify-between mt-4">
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" name="remember" type="checkbox" class="rounded border-outline-variant text-primary focus:ring-primary"/>
                <span class="text-sm text-on-surface-variant">Remember me</span>
            </label>
            @if (Route::has("password.request"))
                <a href="{{ route("password.request") }}" class="text-sm text-primary hover:underline">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="w-full py-4 bg-on-surface text-surface font-label-caps text-label-caps rounded-lg hover:opacity-90 active:scale-[0.98] transition-all mt-6">
            Sign In
        </button>
    </div>
</form>
@endsection
