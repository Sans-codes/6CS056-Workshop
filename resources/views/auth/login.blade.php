<x-layouts.app title="Log in">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Log in</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <button type="submit" class="btn btn-primary mt-2 w-full">Log in</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Create an account</a>
        </p>
    </div>
</x-layouts.app>
