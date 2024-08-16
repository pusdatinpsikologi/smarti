<div wire:ignore>
    <div id="editor"></div>
</div>

@script
    <script>
        const quill = new Quill('#editor', {
          modules: {
            toolbar: [
              [{ header: [1, 2, false] }],
              ['bold', 'italic', 'underline'],
              ['image'],
            ],
          },
          placeholder: 'Compose an epic...',
          theme: 'snow', // or 'bubble'
        });

        quill.on('text-change', function () {
            let value = document.getElementsByClassName('ql-editor')[0].innerHTML;
            @this.set('value', value)
        })
    </script>
@endscript
