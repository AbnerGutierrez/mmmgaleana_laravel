import assert from 'node:assert/strict';
import { test } from 'node:test';
import { MarkdownManager } from '@tiptap/markdown';
import { blogEditorExtensions } from '../../resources/js/blog-editor.js';

function normalizeMarks(document) {
    return JSON.parse(JSON.stringify(document, (key, value) => key === 'marks'
        ? [...value].sort((a, b) => a.type.localeCompare(b.type))
        : value));
}

test('editor formatting survives reopening the saved Markdown', () => {
    const manager = new MarkdownManager({ extensions: blogEditorExtensions() });
    const source = '## Un título\n\n**Fe** y *amor* con ==**esperanza**==.\n\n- Oración\n- Servicio\n\n> Una cita';
    const document = manager.parse(source);
    const saved = manager.serialize(document);
    assert.deepEqual(normalizeMarks(manager.parse(saved)), normalizeMarks(document));
    for (const expected of ['## Un título', '**Fe**', '*amor*', '==', 'esperanza', '- Oración', '> Una cita']) {
        assert.ok(saved.includes(expected), `Missing formatting: ${expected}`);
    }
});

test('editing existing articles preserves images, links and tables', () => {
    const manager = new MarkdownManager({ extensions: blogEditorExtensions() });
    const source = '![Nuestra iglesia](https://example.com/iglesia.jpg)\n\n[Visítanos](https://example.com)\n\n| Día | Hora |\n| --- | --- |\n| Martes | 17:00 |';
    const document = manager.parse(source);
    const saved = manager.serialize(document);
    assert.deepEqual(manager.parse(saved), document);
    assert.ok(saved.includes('iglesia.jpg'));
    assert.ok(saved.includes('[Visítanos](https://example.com)'));
    assert.ok(saved.includes('Martes'));
    assert.ok(JSON.stringify(document).includes('"type":"table"'));
});
