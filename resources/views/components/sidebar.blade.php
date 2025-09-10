<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-44 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
        <div class="p-2 group border-b">
            <a href="#" class="flex items-center">
                <img src="{{ asset('images/avatar/' . Auth::user()->avatar) }}" alt="profile"
                    class="h-10 w-10 rounded-full border-teal-900 border" />
                <div class="flex flex-col">
                    <span class="ms-3 font-bold text-sm text-teal-400">
                        @if (Auth::user()->nama_lengkap)
                            {{ Auth::user()->nama_lengkap }}
                        @else
                            {{ Auth::user()->name }}
                        @endif
                    </span>
                    <span class="ms-3 font-light capitalize text-teal-600">
                        @if (Auth::user()->role === 'siswa')
                            Peserta
                        @else
                            {{ Auth::user()->role }}
                        @endif
                    </span>
                </div>
            </a>
        </div>

        <ul class="space-y-2 font-medium mt-10">
            <x-fragments.sidebar-item route="dashboard" icon="gauge"
                colors="emerald">Dashboard</x-fragments.sidebar-item>
            
            @if (Auth::user()->role === 'admin')
                <x-sidebar-dropdown id="alumni" title="Manajemen Alumni" icon="fa-solid fa-graduation-cap" routes="alumni-verification"
                    color="emerald">
                    <x-fragments.sidebar-item route="alumni-verification.index" icon="fa-solid fa-user-graduate" colors="emerald">
                        Verifikasi Alumni
                    </x-fragments.sidebar-item>

                    <x-fragments.sidebar-item route="alumni-verification.all" icon="fa-solid fa-users" colors="emerald">
                        Daftar Alumni
                    </x-fragments.sidebar-item>
                </x-sidebar-dropdown>
            @endif
            
            @if (
                (Auth::user()->role === 'siswa' && Auth::user()->siswaDetail && Auth::user()->siswaDetail->status === 'alumni') ||
                    Auth::user()->role === 'alumni' ||
                    Auth::user()->role === 'admin')
                <x-fragments.sidebar-item route="forum-alumni.index" icon="fa-solid fa-comments" colors="emerald">
                    Forum Alumni
                </x-fragments.sidebar-item>
            @endif

        </ul>
    </div>
</aside>
