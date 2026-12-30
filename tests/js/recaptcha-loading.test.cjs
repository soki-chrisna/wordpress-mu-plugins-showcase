const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { resolve } = require('node:path');
const test = require('node:test');
const { runInNewContext } = require('node:vm');

const loader = readFileSync(resolve(__dirname, '../../plugins/recaptcha-loading/loader.js'), 'utf8');
const settings = {
    src: 'https://www.google.com/recaptcha/api.js?onload=demo',
    selector: '.demo-multi-step-form form.elementor-form',
    scriptId: 'elementor-recaptcha-api-js',
};

function start({ hidden = true, hasStep = true, canObserve = true } = {}) {
    const scripts = [];
    let update;
    let disconnected = false;
    let attached = true;
    const step = { classList: { contains: (name) => name === 'elementor-hidden' && hidden } };
    const form = {
        querySelector: () => ({ closest: () => hasStep ? step : null }),
        contains: (node) => attached && node === step,
    };
    class Observer {
        constructor(callback) { update = callback; }
        observe(target) { assert.equal(target, form); }
        disconnect() { disconnected = true; }
    }
    const document = {
        querySelector: (selector) => selector === settings.selector ? form : null,
        getElementById: (id) => scripts.find((script) => script.id === id),
        createElement: () => ({}),
        head: { appendChild: (script) => scripts.push(script) },
    };
    runInNewContext(loader.trimEnd() + '(' + JSON.stringify(settings) + ');', {
        document,
        window: { MutationObserver: canObserve ? Observer : undefined },
    });
    return {
        scripts,
        reveal: () => { hidden = false; update(); },
        remove: () => { attached = false; update(); },
        isDisconnected: () => disconnected,
    };
}

test('loads once when the hidden reCAPTCHA step opens', () => {
    const page = start();
    assert.equal(page.scripts.length, 0);
    page.reveal();
    page.reveal();
    assert.equal(page.scripts.length, 1);
    assert.equal(page.scripts[0].src, settings.src);
    assert.equal(page.isDisconnected(), true);
});

test('loads immediately when deferral is unavailable', () => {
    for (const options of [{ hidden: false }, { hasStep: false }, { canObserve: false }]) {
        assert.equal(start(options).scripts.length, 1);
    }
});

test('falls back when Elementor removes the observed step', () => {
    const page = start();
    page.remove();
    assert.equal(page.scripts.length, 1);
    assert.equal(page.isDisconnected(), true);
});
