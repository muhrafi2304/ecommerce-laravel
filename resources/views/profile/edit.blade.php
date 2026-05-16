@extends("layouts.app")

@section("title", " | Profile")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">Profile</h1>

    <div class="space-y-6">
        {{-- Update Profile Information --}}
        <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
            <h2 class="font-semibold text-lg text-[#e5e2e1] mb-1">Profile Information</h2>
            <p class="text-sm text-[#cac5d5] mb-6">Update your account's profile information and email address.</p>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('patch')

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-[#b7c4ff] text-[#003ec7] px-6 py-2 rounded-lg font-medium text-sm hover:bg-[#dde1ff] active:scale-[0.98] transition-all">Save</button>

                    @if (session('status') === 'profile-updated')
                        <p class="text-sm text-[#b7c4ff]">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        {{-- Update Password --}}
        <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
            <h2 class="font-semibold text-lg text-[#e5e2e1] mb-1">Update Password</h2>
            <p class="text-sm text-[#cac5d5] mb-6">Ensure your account is using a long, random password to stay secure.</p>

            <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Current Password</label>
                    <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">New Password</label>
                    <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Confirm Password</label>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="bg-[#b7c4ff] text-[#003ec7] px-6 py-2 rounded-lg font-medium text-sm hover:bg-[#dde1ff] active:scale-[0.98] transition-all">Save</button>

                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-[#b7c4ff]">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        {{-- Delete Account --}}
        <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
            <h2 class="font-semibold text-lg text-[#e5e2e1] mb-1">Delete Account</h2>
            <p class="text-sm text-[#cac5d5] mb-6">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>

            <button type="button" onclick="document.getElementById('delete-modal').classList.remove('hidden')" class="bg-[#93000a] text-[#ffb4ab] px-6 py-2 rounded-lg font-medium text-sm hover:bg-[#a3000b] transition-all">
                Delete Account
            </button>

            <div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                <div class="bg-[#121217] border border-[#44464f] rounded-xl p-6 md:p-8 max-w-md w-full mx-4">
                    <h3 class="font-semibold text-lg text-[#e5e2e1] mb-2">Are you sure you want to delete your account?</h3>
                    <p class="text-sm text-[#cac5d5] mb-6">Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm.</p>

                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <div class="flex flex-col gap-2 mb-6">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Password</label>
                            <input id="password" name="password" type="password" placeholder="Enter your password" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm"/>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="document.getElementById('delete-modal').classList.add('hidden')" class="px-4 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-sm text-[#cac5d5] hover:text-[#e5e2e1] transition-all">Cancel</button>
                            <button type="submit" class="bg-[#93000a] text-[#ffb4ab] px-4 py-2 rounded-lg font-medium text-sm hover:bg-[#a3000b] transition-all">Delete Account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection