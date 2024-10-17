<div class="flex h-auto w-full flex-wrap gap-5 font-inter">
    @foreach ($list_of_companies->company as $company)
        <div
            class="flex h-[310px] max-h-[320px] w-[239px] max-w-[239px] cursor-pointer flex-col overflow-hidden rounded-lg border bg-white"
            wire:key="{{ $company->id }}"
            wire:click="redirectToDetailCompanyPage('{{ $company->id }}')"
        >
            <figure class="aspect-[4/3] w-full">
                <img
                    src="{{ $company->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                    alt="logo-{{ $company->name }}"
                    class="h-full w-full object-cover"
                />
            </figure>
            <div class="p-4">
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
