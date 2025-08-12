<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Tambahkan setelah form tag -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li style="color: red;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Username -->
        <div class="mt-4">
            <label for="username">Username</label>
            <input id="username" class="block mt-1 w-full" type="text" name="username" required autofocus />
        </div>

        <!-- Nama -->
        <div class="mt-4">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" required />
        </div>

        <!-- Gender -->
        <div class="mt-4">
            <label for="gender">Gender</label>
            <select name="gender" class="block mt-1 w-full" required>
                <option value="M">Laki-laki</option>
                <option value="F">Perempuan</option>
            </select>
        </div>

        <!-- Pass -->
        <div class="mt-4">
            <label for="password">Password</label>
            <input id="password" class="block mt-1 w-full" type="password" name="password" required />
        </div>

        <!-- Konfir Pass -->
        <div class="mt-4">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

</x-guest-layout>
