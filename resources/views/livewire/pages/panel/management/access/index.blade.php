<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\DTO\Users\UpdateUserRole;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_user_roles;
    public $list_of_companies;

    public string $navigation = 'first-nav';

    public function boot(UserPermissionsService $userPermissionsService, CompanyService $companyService)
    {
        $this->userPermissionsService = $userPermissionsService;
        $this->companyService = $companyService;
    }

    public function mount()
    {
        // perusahaan: Psikologi UI
        $this->list_of_user_roles = $this->userPermissionsService->getListOfStaffInCompany(
            'zgbckyfrrcl58n9', // fixed ID
        );

        // daftar perusahaan(B2B) yang terdaftar di SMARTI
        $this->list_of_companies = $this->companyService->getAllRegisteredCompanies();

        if (Session::get('navigation')) {
            $this->navigation = Session::get('navigation');
        } else {
            Session::put('navigation', 'first-nav');
        }
    }

    public function updateSingleStaff(string $appId)
    {
        // TODO: ganti sesuai inputan user
        // kontrak payload
        $updated_staff = new UpdateUserRole(
            'staff baru',
            'staff1@psycho.com',
            'Staff',
            'mimin',
            'pria',
            new DateTime('1995-01-01'),
            'Banjarnegara',
        );

        $this->userPermissionsService->updateSingleStaff($appId, $updated_staff);
    }

    public function deleteSingleStaff(string $appId)
    {
        $this->userPermissionsService->deleteSingleStaff($appId);
    }

    public function deleteManyStaff(array $appId)
    {
        $this->userPermissionsService->deleteManyStaff($appId);
    }

    public function redirectToAddPage()
    {
        $id = $this->navigation === 'first-nav' && 1;
        $navigation = $this->navigation === 'first-nav' ? 'psychology-ui/{id}/add-staff' : 'company/add';
        return $this->redirectRoute("access/{$navigation}", $id);
    }

    public function changeNavigation(string $navigation)
    {
        $this->navigation = $navigation;
        Session::put('navigation', $this->navigation);
    }
}; ?>

<main class="flex h-full max-h-screen flex-col items-center" x-data="{ navigation: @entangle('navigation') }">
    <hgroup x-ref="header_main" class="relative w-full">
        <h2 class="p-8 font-quicksand text-3xl font-bold">Akses</h2>
        <nav class="absolute right-1/2 top-1/2 -translate-y-1/2 translate-x-1/2">
            <ul class="flex items-center gap-2.5 border-b-2">
                <li
                    id="first-nav"
                    class="-mb-0.5 flex cursor-pointer select-none items-center gap-x-2 border-b-2 border-transparent px-3 py-2 text-sm font-medium text-gray-800"
                    x-on:click="navigation = 'first-nav'"
                    x-bind:class="{
                        'border-blue-ui text-blue-ui': navigation === 'first-nav',
                        'border-transparent text-gray-800': navigation !== 'first-nav',
                    }"
                    wire:click="changeNavigation('first-nav')"
                >
                    <x-icon-building stroke-width="1.5" class="w-4" />
                    Psikologi UI
                </li>
                <li
                    id="second-nav"
                    class="-mb-0.5 flex cursor-pointer select-none items-center gap-x-2 border-b-2 border-transparent px-3 py-2 text-sm font-medium text-gray-800"
                    x-on:click="navigation = 'second-nav'"
                    x-bind:class="{
                        'border-blue-ui text-blue-ui': navigation === 'second-nav',
                        'border-transparent text-gray-800': navigation !== 'second-nav',
                    }"
                    wire:click="changeNavigation('second-nav')"
                >
                    <x-icon-building-2 stroke-width="1.5" class="w-4" />
                    Perusahaan
                    <p class="rounded-full bg-[#DBEAFE] px-1.5 text-[10px] font-medium text-blue-ui">10</p>
                </li>
            </ul>
        </nav>
    </hgroup>

    <section
        :style="`max-height: calc(100% - ${$refs.header_main.offsetHeight}px);`"
        class="grid h-full w-full place-items-center"
        x-ref="section_main"
    >
        <article :style="`max-height: ${$refs.section_main.offsetHeight}px;`" class="h-full w-full translate-x-0 p-8">
            @if ($this->navigation === 'first-nav')
                <article class="grid h-full w-full place-items-center">
                    <figure class="aspect-square w-[354px]">
                        @if ($this->navigation === 'first-nav')
                            <img
                                src="/images/illustration/social-person.png"
                                alt="social-illustration"
                                class="aspect-square h-full w-full object-cover object-center"
                            />
                        @else
                            <img
                                src="/images/illustration/social-hand.png"
                                alt="social-illustration"
                                class="aspect-square h-full w-full object-cover object-center"
                            />
                        @endif
                    </figure>
                    <button
                        wire:click="redirectToAddPage"
                        class="mt-12 rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
                    >
                        Tambah {{ $this->navigation === 'first-nav' ? 'Staff' : 'Perusahaan' }}
                    </button>
                </article>
            @else
                <hgroup
                    x-ref="header_article"
                    class="fixed left-0 top-0 flex w-full flex-row items-center bg-soft-blue-ui px-8 py-4"
                >
                    <label
                        for="search-items"
                        class="flex w-fit max-w-60 items-center gap-x-1 border-b border-gray-200 px-4 py-2.5 text-gray-500"
                    >
                        <x-icon-search class="h-3.5 w-3.5" />
                        <input
                            id="search-items"
                            type="search"
                            placeholder="{{ __('Cari') }}"
                            class="w-full border-none bg-transparent p-0 font-medium focus:border-none focus:outline-none focus:ring-0"
                        />
                    </label>

                    <label class="relative ml-2.5 w-20 select-none rounded-lg border bg-white shadow-text-input">
                        <button class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500">
                            <span class="textgr text-base font-medium" x-text="itemsPerPage"></span>

                            <x-icon-chevrons-up-down class="h-4 w-4" />
                        </button>

                        <ul class="absolute left-0 top-12 z-20 hidden w-fit min-w-full rounded-lg border bg-white">
                            @foreach (array_fill(0, 5, null) as $key => $item)
                                <li
                                    class="inline-flex w-full cursor-pointer items-center justify-between gap-x-2 px-4 py-3.5 text-gray-500 hover:bg-slate-100"
                                >
                                    {{ ($key + 1) * 1 }}
                                    <x-icon-check />
                                </li>
                            @endforeach
                        </ul>
                    </label>

                    <button
                        class="ml-auto rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                    >
                        Tambah Perusahaan
                    </button>
                </hgroup>

                <ul class="grid max-h-full grid-cols-12 gap-5 overflow-y-scroll pt-16">
                    @foreach (array_fill(0, 10, null) as $key => $item)
                        <li
                            class="col-span-12 flex cursor-pointer flex-col gap-y-0 overflow-hidden rounded-xl bg-white sm:col-span-6 lg:col-span-4 xl:col-span-3"
                        >
                            <figure class="grid aspect-video w-full place-items-center bg-white">
                                <img
                                    src="http://localhost:9000/psychoo-app/logo-{{ $key % 4 }}.jpg"
                                    alt="logo-{{ $key % 4 }}"
                                    class="grid h-full w-full place-items-center object-cover object-center before:object-center"
                                />
                            </figure>
                            <div class="space-y-2.5 p-5">
                                <h5 class="line-clamp-1 text-lg font-semibold">PT. Unilever Indonesia</h5>
                                <h6 class="line-clamp-1">50 Pengguna | 3 Proyek</h6>
                                <p class="break-all">
                                    Emilia Regar
                                    <br />
                                    Project Manager
                                    <br />
                                    emil@email.com
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>
    </section>
</main>
