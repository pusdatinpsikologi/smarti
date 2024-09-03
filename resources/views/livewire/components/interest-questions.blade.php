<section class="flex w-full items-center justify-center pt-24">
    <div class="w-full flex flex-row items-center gap-x-14 px-36">
        <blockquote class="max-w-72 flex-1 text-gray-800">
            <h6 class="text-base font-semibold">Instruksi</h6>
            <br>
            <p class="font-normal text-base">
                Pilih Satu Aktivitas yang paling disukai dan satu aktivitas yang
                paling tidak disukai.
            </p>
        </blockquote>
        <menu class="flex-1 space-y-5">
            <h6 class="w-full text-right">
                <span class="inline-block text-center w-1/5">Disukai</span>
                <span class="inline-block text-center w-1/5">Tidak Disukai</span>
            </h6>

            <li class="grid grid-cols-5 rounded-xl border divide-x">
                <p class="col-span-3 px-5 py-2.5">Membaca Novel Misteri</p>
                <label for="+1" class="col-span-1 has-[:checked]:bg-blue-100 bg-white grid place-items-center">
                    <input id="+1" type="radio">
                </label>
                <label for="-1" class="col-span-1 has-[:checked]:bg-red-100 bg-white grid place-items-center">
                    <input id="-1" type="radio">
                </label>
            </li>
        </menu>
    </div>
</section>
