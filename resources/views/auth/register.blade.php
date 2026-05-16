@extends("layouts.guest")

@section("title", " | Register")

@section("content")
<div class="text-center mb-8">
    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-2">Create Account</h1>
    <p class="text-on-surface-variant">Join SneakerID for exclusive drops</p>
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

<form method="POST" action="{{ route("register") }}">
    @csrf

    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <label for="name" class="font-label-caps text-label-caps text-on-surface-variant">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old("name") }}" required autofocus autocomplete="name" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter your name"/>
        </div>

        <div class="flex flex-col gap-2">
            <label for="email" class="font-label-caps text-label-caps text-on-surface-variant">Email</label>
            <input id="email" name="email" type="email" value="{{ old("email") }}" required autocomplete="username" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter your email"/>
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="font-label-caps text-label-caps text-on-surface-variant">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Create a password"/>
        </div>

        <div class="flex flex-col gap-2">
            <label for="password_confirmation" class="font-label-caps text-label-caps text-on-surface-variant">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Confirm your password"/>
        </div>

        <button type="submit" class="w-full py-4 bg-on-surface text-surface font-label-caps text-label-caps rounded-lg hover:opacity-90 active:scale-[0.98] transition-all mt-6">
            Create Account
        </button>
    </div>
</form>
@endsection
