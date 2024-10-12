<div class="flex h-auto w-full flex-wrap gap-5 font-inter">
    @foreach ($list_of_companies->company as $company)
        <div
            class="flex h-[287px] max-h-[287px] w-[239px] max-w-[239px] cursor-pointer flex-col overflow-hidden rounded-lg border bg-white"
            wire:key="{{ $company->id }}"
            wire:click="redirectToDetailCompanyPage('{{ $company->id }}')"
        >
            <figure class="aspect-video w-full place-items-center">
                <img
                    src=""
                    0
                    alt="logo-{{ $company->name }}"
                    class="grid h-full w-full place-items-center object-cover object-center before:object-center"
                />
            </figure>
            <div class="space-y-2.5 p-5">
                <h5 class="line-clamp-1 text-lg font-semibold">{{ $company->name }}</h5>
                <h6 class="line-clamp-1 text-xs">{{ $company->total_staff }} Pengguna | 3 Proyek</h6>
                <p class="break-all text-xs text-gray-500">
                    <span class="font-bold">{{ $company->pic_name }}</span>
                    <br />
                    {{ $company->occupation }}
                    <br />
                    {{ $company->email }}
                </p>
            </div>
        </div>
    @endforeach
</div>
