@extends('layouts.auth-layouts')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex justify-center items-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 lg:p-12">
            <div class="w-full flex justify-center items-center space-x-1.5 mb-2">
                <img src="/images/logo.png" alt="syneps-logo" class="w-14 h-14">
                <h1 class="font-extrabold text-2xl sm:text-3xl text-transparent bg-clip-text bg-gradient-to-br from-teal-300 via-emerald-300 to-emerald-400">
                    Syneps Academy
                </h1>
            </div>
            <p class="text-gray-600 mb-8 text-center">
                Login ke Akunmu
            </p>

            <form class="space-y-6" method="POST" action="{{ route('login.store') }}">
                @csrf

                <x-fragments.text-field id="nameOrEmail" name="nameOrEmail" type="text"
                    label="Name atau Email" placeholder="Masukan Name atau Email" :value="old('nameOrEmail')"
                    :error="$errors->first('nameOrEmail')" required />

                <x-fragments.text-field id="password" name="password" type="password" label="Password"
                    placeholder="Masukan Password" :value="old('password')" :error="$errors->first('password')" required />

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                            class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded"
                            {{ old('remember') ? 'checked' : '' }} />
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                            Remember me
                        </label>
                    </div>
                </div>

                <x-fragments.gradient-button type="submit">
                    Sign In
                </x-fragments.gradient-button>
            </form>

            <!-- Alumni Registration Link -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Alumni baru? 
                    <a href="{{ route('alumni.register') }}" class="font-medium text-teal-600 hover:text-teal-500 transition duration-200">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
