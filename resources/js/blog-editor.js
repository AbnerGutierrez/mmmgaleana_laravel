import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import { Markdown } from '@tiptap/markdown';
import Highlight from '@tiptap/extension-highlight';
import Image from '@tiptap/extension-image';
import { TableKit } from '@tiptap/extension-table';

export const blogEditorExtensions = () => [
    StarterKit.configure({ link: { openOnClick: false } }),
    Markdown,
    Highlight,
    Image.configure({ inline: true }),
    TableKit,
];

export function mountBlogEditors() {
    document.querySelectorAll('[data-blog-editor]').forEach((root) => {
        const field = root.querySelector('textarea');
        const surface = root.querySelector('[data-editor-surface]');
        const controls = root.querySelector('.blog-editor-controls');
        const blockStyle = root.querySelector('[data-editor-block]');
        const error = root.querySelector('[data-editor-error]');
        const form = root.closest('form');
        const buttons = [...root.querySelectorAll('[data-editor-action]')];
        let changed = false;

        const editor = new Editor({
            element: surface,
            extensions: blogEditorExtensions(),
            content: field.value,
            contentType: 'markdown',
            editorProps: {
                attributes: {
                    role: 'textbox',
                    'aria-label': 'Contenido del artículo',
                    'aria-multiline': 'true',
                    'aria-required': 'true',
                    'aria-describedby': 'blog-editor-help',
                },
            },
            onUpdate: ({ editor }) => {
                changed = true;
                field.value = editor.getMarkdown();
                if (!editor.isEmpty) {
                    error.hidden = true;
                    editor.view.dom.removeAttribute('aria-invalid');
                }
            },
        });

        const actions = {
            bold: () => editor.chain().focus().toggleBold().run(),
            italic: () => editor.chain().focus().toggleItalic().run(),
            highlight: () => editor.chain().focus().toggleHighlight().run(),
            bulletList: () => editor.chain().focus().toggleBulletList().run(),
            orderedList: () => editor.chain().focus().toggleOrderedList().run(),
            blockquote: () => editor.chain().focus().toggleBlockquote().run(),
            clear: () => editor.chain().focus().clearNodes().unsetAllMarks().run(),
            undo: () => editor.chain().focus().undo().run(),
            redo: () => editor.chain().focus().redo().run(),
        };

        const updateControls = () => {
            blockStyle.value = [1, 2, 3, 4, 5, 6].find((level) => editor.isActive('heading', { level }))?.toString() || 'paragraph';
            buttons.forEach((button) => {
                const action = button.dataset.editorAction;
                if (button.hasAttribute('aria-pressed')) button.setAttribute('aria-pressed', String(editor.isActive(action)));
                if (action === 'undo') button.disabled = !editor.can().undo();
                if (action === 'redo') button.disabled = !editor.can().redo();
            });
        };

        buttons.forEach((button) => {
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => actions[button.dataset.editorAction]?.());
        });
        blockStyle.addEventListener('change', () => {
            const chain = editor.chain().focus();
            if (blockStyle.value === 'paragraph') chain.setParagraph().run();
            else chain.setHeading({ level: Number(blockStyle.value) }).run();
        });
        editor.on('transaction', updateControls);
        form.addEventListener('submit', (event) => {
            if (changed) field.value = editor.getMarkdown();
            const empty = editor.isEmpty;
            const tooLong = field.value.length > field.maxLength;
            if (empty || tooLong) {
                event.preventDefault();
                error.textContent = empty ? 'Escribe el contenido del artículo antes de guardar.' : 'El contenido no puede superar los 100 000 caracteres.';
                error.hidden = false;
                editor.view.dom.setAttribute('aria-invalid', 'true');
                editor.commands.focus();
            }
        });

        field.required = false;
        field.hidden = true;
        controls.hidden = false;
        surface.hidden = false;
        updateControls();
    });
}
