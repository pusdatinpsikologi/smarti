@php
    $isEditable = $isEditable ?? true;
    $isShowButtonBold = $isShowButtonBold ?? true;
    $isShowButtonItalic = $isShowButtonItalic ?? true;
    $isShowButtonUnderline = $isShowButtonUnderline ?? true;
    $isShowButtonStrike = $isShowButtonStrike ?? true;
    $isShowButtonLink = $isShowButtonLink ?? true;
    $isShowButtonOrderedList = $isShowButtonOrderedList ?? true;
    $isShowButtonAlignment = $isShowButtonAlignment ?? true;
    $isShowButtonTrash = $isShowButtonTrash ?? true;
@endphp

<div
    x-data="setupEditor(@entangle($attributes['wire:model']), {{ json_encode($isEditable) }})"
    x-init="() => init($refs.editor)"
    wire:ignore
    {{ $attributes->whereDoesntStartWith('wire:model') }}
>
    <div class="rounded-xl border bg-white">
        <div class="flex space-x-1 border-gray-100 p-1" id="toolbar-header">
            @if ($isShowButtonBold)
                <div x-data="{ isBold: false }">
                    <button
                        class="rounded-full"
                        :class="{
                        'bg-gray-300': isBold,
                        'hover:bg-gray-200': !isBold,
                    }"
                        @click="toggleBold(); isBold = !isBold"
                    >
                        <x-icon-bold-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonItalic)
                <div x-data="{ isItalic: false }">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isItalic,
                            'hover:bg-gray-200': !isItalic,
                        }"
                        @click="toggleItalic(); isItalic = !isItalic"
                    >
                        <x-icon-italic-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonUnderline)
                <div x-data="{ isUnderline: false }">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isUnderline,
                            'hover:bg-gray-200': !isUnderline,
                        }"
                        @click="toggleUnderline(); isUnderline = !isUnderline"
                    >
                        <x-icon-underline-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonStrike)
                <div x-data="{ isStrike: false }">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isStrike,
                            'hover:bg-gray-200': !isStrike,
                        }"
                        @click="toggleStrike(); isStrike = !isStrike"
                    >
                        <x-icon-strike-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonLink)
                <div x-data="{ isLink: false }">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isLink,
                            'hover:bg-gray-200': !isLink,
                        }"
                        @click="setLink(); isLink = !isLink"
                    >
                        <x-icon-link-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonOrderedList)
                <div x-data="{ isOrderedList: false }" class="m-auto">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isOrderedList,
                            'hover:bg-gray-200': !isOrderedList,
                        }"
                        @click="orderedList(); isOrderedList = !isOrderedList"
                    >
                        <x-icon-ordered-list-toolbar />
                    </button>
                </div>
            @endif

            @if ($isShowButtonAlignment)
                <div x-data="{ isAlignment: false }" class="m-auto">
                    <button
                        class="rounded-full"
                        :class="{
                            'bg-gray-300': isAlignment,
                            'hover:bg-gray-200': !isAlignment,
                        }"
                        @click="setTextAlign('justify'); isAlignment = !isAlignment"
                    >
                        <x-icon-text-align-toolbar />
                    </button>
                </div>
            @endif
        </div>

        <div x-ref="editor"></div>

        <div class="flex space-x-1 px-1 pb-1 pt-7" id="toolbar-footer">
            <div x-data="{ isImage: false, isShow: $wire.entangle('isShowAttachment') }" x-show="isShow">
                <button
                    class="rounded-full"
                    :class="{
                        'bg-gray-300': isImage,
                        'hover:bg-gray-200': !isImage,
                    }"
                    @click="$refs.hiddenInput.click()"
                >
                    <x-icon-attachment-toolbar />
                </button>

                <input
                    type="file"
                    x-ref="hiddenInput"
                    @change="attachImage($event)"
                    type="file"
                    hidden
                    accept="image/jpg, image/jpeg, image/png"
                    wire:model="attachment"
                />
            </div>
            @if ($isShowButtonTrash)
                <div x-data="{ isClearContent: false }">
                    <button
                        class="rounded-full hover:bg-gray-200"
                        @click="clearContent(); isClearContent = !isClearContent"
                    >
                        <x-icon-trash-toolbar />
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
