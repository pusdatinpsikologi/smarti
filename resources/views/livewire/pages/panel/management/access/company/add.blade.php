<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    //
}; ?>

<section class="flex h-screen flex-col items-center" x-data="{ navigation: 'second-nav' }">
    <hgroup class="relative flex w-full flex-col items-start px-12 py-8">
        <menu class="flex items-center gap-4 font-medium">
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-gray-800">Akses</h3>
            </li>
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-blue-ui">Perusahaan</h3>
            </li>
        </menu>
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Perusahaan</h2>
    </hgroup>

    <article class="flex w-full flex-col px-12 py-8">
        <form action="" class="space-y-4">
            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="company" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="company" :value="__('Nama Perusahaan')" />
                    <x-forms.text-input
                        placeholder="PT. Unilever Indonesia"
                        id="company"
                        class="mt-1 block w-full"
                        name="company"
                        required
                        autofocus
                        wire:model="form.company"
                    />
                </label>

                <label for="industry" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="industry" :value="__('Industri')" />
                    <x-forms.text-input
                        placeholder="Consumer Goods"
                        id="industry"
                        class="mt-1 block w-full"
                        name="industry"
                        required
                        autofocus
                        wire:model="form.industry"
                    />
                </label>
            </fieldset>

            <fieldset class="flex w-full justify-between gap-x-5">
                <label for="pic" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="pic" :value="__('Nama PIC')" />
                    <x-forms.text-input
                        placeholder="PT. Unilever Indonesia"
                        id="pic"
                        class="mt-1 block w-full"
                        name="pic"
                        required
                        autofocus
                        wire:model="form.pic"
                    />
                </label>

                <label for="email" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="email" :value="__('Email')" />
                    <x-forms.text-input
                        placeholder="Consumer Goods"
                        id="email"
                        class="mt-1 block w-full"
                        name="email"
                        required
                        autofocus
                        wire:model="form.email"
                    />
                </label>

                <label for="position" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="position" :value="__('Jabatan')" />
                    <x-forms.text-input
                        placeholder="Consumer Goods"
                        id="position"
                        class="mt-1 block w-full"
                        name="position"
                        required
                        autofocus
                        wire:model="form.position"
                    />
                </label>
            </fieldset>

            <fieldset class="flex w-full flex-col justify-between gap-x-5">
                <label for="logo" class="flex flex-1 flex-col gap-1">
                    <x-forms.input-label for="logo" :value="__('Logo Perusahaan')" />
                    <input id="logo" type="file" hidden class="hidden" />
                    <div
                        class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                    >
                        <div
                            class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                        >
                            <div class="flex flex-col items-center">
                                <figure class="w-[70px]">
                                    <img src="/images/image_group.jpg" alt="" />
                                </figure>
                                <p class="mt-5 font-medium text-gray-800">
                                    Drop your files here or
                                    <span class="font-semibold text-blue-600">Browse</span>
                                </p>
                                <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                            </div>
                        </div>
                    </div>
                </label>
            </fieldset>

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                >
                    Simpan Perusahaan Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </article>
</section>
