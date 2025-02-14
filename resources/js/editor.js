import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import TextAlign from '@tiptap/extension-text-align';
import Underline from '@tiptap/extension-underline';
import Image from '@tiptap/extension-image';

document.addEventListener('alpine:init', () => {
    window.setupEditor = function (content, isEditable) {
        let editor;
        return {
            content: content,
            init(element) {
                editor = new Editor({
                    editorProps: {
                        attributes: {
                            class: 'h-auto border-t-[1px] p-2 focus:outline-none text-secondary-gray text-sm',
                        },
                    },
                    element: element,
                    editable: isEditable,
                    extensions: [
                        StarterKit.configure({
                            orderedList: {
                                HTMLAttributes: {
                                    class: 'list-decimal ml-10',
                                },
                            },
                        }),
                        Underline,
                        Link.configure({
                            openOnClick: false,
                            autolink: true,
                            defaultProtocol: 'https',
                        }),
                        TextAlign.configure({
                            types: ['heading', 'paragraph'],
                        }),
                        Image.configure({
                            allowBase64: true,
                            HTMLAttributes: {
                                class: 'image-on-toolbar',
                            },
                        }),
                    ],
                    content: this.content,
                    onUpdate: ({ editor }) => {
                        this.content = editor.getHTML();
                        Livewire.dispatch('content changed');
                    },
                });

                this.editor = editor;

                this.toggleBold = () => editor.chain().toggleBold().focus().run();
                this.toggleItalic = () => editor.chain().toggleItalic().focus().run();
                this.toggleUnderline = () => editor.chain().toggleUnderline().focus().run();
                this.toggleStrike = () => editor.chain().toggleStrike().focus().run();
                this.setTextAlign = (alignment) => editor.commands.setTextAlign(alignment);

                this.setLink = () => {
                    const previousUrl = editor.getAttributes('link').href;
                    const url = window.prompt('URL', previousUrl);

                    if (url === '' || url === null) {
                        editor.commands.unsetLink();
                        return;
                    }

                    editor.commands.setLink({ href: url, class: 'text-blue-ui underline' });
                };

                this.orderedList = () => editor.commands.toggleOrderedList();

                this.clearContent = () => editor.commands.clearContent(true);

                this.$watch('content', (content) => {
                    // If the new content matches TipTap's then we just skip.
                    if (content === editor.getHTML()) return;

                    /*
                      Otherwise, it means that a force external to TipTap
                      is modifying the data on this Alpine component,
                      which could be Livewire itself.
                      In this case, we just need to update TipTap's
                      content and we're good to do.
                      For more information on the `setContent()` method, see:
                        https://www.tiptap.dev/api/commands/set-content
                    */
                    editor.commands.setContent(content, false);
                });
            },

            attachImage(event) {
                const file = event.target.files[0];
                if (!file) return;

                const reader = new FileReader();

                reader.onload = (e) => {
                    const base64Image = e.target.result;
                    editor.chain().focus().setImage({ src: base64Image }).run();
                };

                reader.readAsDataURL(file);
                event.target.value = '';
            },
        };
    };
});
