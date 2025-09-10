@extends('layouts.auth')

@section('title', 'Registrasi Berhasil')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-green-100">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Registrasi Berhasil!
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Terima kasih telah mendaftar sebagai alumni
            </p>
        </div>

        <div class="bg-white shadow-xl rounded-lg p-8">
            <div class="space-y-6">
                <!-- Success Icon and Message -->
                <div class="text-center">
                    <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-green-100 mb-4">
                        <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">
                        Pendaftaran Anda Telah Diterima
                    </h3>
                </div>

                <!-- Status Information -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Status: Menunggu Verifikasi
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>Akun Anda saat ini berstatus <strong>pending</strong> dan sedang menunggu verifikasi dari admin.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="space-y-4">
                    <h4 class="text-sm font-medium text-gray-900">Langkah Selanjutnya:</h4>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-100 text-blue-600 text-xs font-medium">1</div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-gray-700">Admin akan meninjau dan memverifikasi data Anda</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-100 text-blue-600 text-xs font-medium">2</div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-gray-700">Anda akan menerima email notifikasi hasil verifikasi</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-100 text-blue-600 text-xs font-medium">3</div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-gray-700">Jika disetujui, Anda dapat login dan mengakses forum</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Notification Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">
                                Periksa Email Anda
                            </h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>Pastikan untuk memeriksa email Anda secara berkala untuk mendapatkan update status verifikasi.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('index') }}" 
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 px-4 rounded-md text-sm font-medium transition duration-200">
                        Kembali ke Beranda
                    </a>
                    <a href="{{ route('login.index') }}" 
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center py-2 px-4 rounded-md text-sm font-medium transition duration-200">
                        Halaman Login
                    </a>
                </div>

                <!-- Contact Info -->
                <div class="text-center pt-4 border-t border-gray-200">
                    <p class="text-xs text-gray-500">
                        Butuh bantuan? Hubungi admin melalui email atau kontak yang tersedia.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
