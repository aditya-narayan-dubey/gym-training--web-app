// This optional test uses a tiny simulated DOM; no packages are required.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

function element(props = {}) {
    return {
        listeners: {},
        attributes: {},
        classes: new Set(),
        textContent: '',
        ...props,
        addEventListener(name, callback) {
            this.listeners[name] = callback;
        },
        setAttribute(name, value) {
            this.attributes[name] = value;
        },
        getAttribute(name) {
            return this.attributes[name];
        },
        focus() {
            this.focused = true;
        },
        classList: null
    };
}
const tabs = ['beginner', 'intermediate', 'advanced'].map((level) => {
    const tab = element({ dataset: { level } });
    tab.setAttribute('aria-selected', String(level === 'beginner'));
    tab.classList = {
        toggle(name, enabled) {
            enabled ? tab.classes.add(name) : tab.classes.delete(name);
        }
    };
    return tab;
});
const fields = {
    togglePassword: element(),
    password: element({ type: 'password', value: 'pass1234' }),
    registerForm: element(),
    confirmPassword: element({ value: 'wrong' }),
    formError: element(),
    fitnessForm: element(),
    livePreview: element(),
    age: element({ value: '22' }),
    sex: element({ value: 'male' }),
    height: element({ value: '170' }),
    weight: element({ value: '65' }),
    activity: element({ value: 'light' }),
    'panel-beginner': element(),
    'panel-intermediate': element({ hidden: true }),
    'panel-advanced': element({ hidden: true })
};
const document = {
    getElementById(id) {
        return fields[id] || null;
    },
    querySelectorAll() {
        return tabs;
    },
    addEventListener(name, callback) {
        if (name === 'DOMContentLoaded') callback();
    }
};
vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../assets/script.js'), 'utf8'), {
    document
});
fields.togglePassword.listeners.click();
assert.equal(fields.password.type, 'text');
assert.equal(fields.togglePassword.textContent, 'Hide');

let prevented = false;
fields.registerForm.listeners.submit({
    preventDefault() {
        prevented = true;
    }
});
assert.equal(prevented, true);
assert.equal(fields.formError.textContent, 'Passwords do not match.');

assert.match(fields.livePreview.textContent, /2,400 kcal/);
fields.weight.value = '70';
fields.fitnessForm.listeners.input();
assert.match(fields.livePreview.textContent, /2,500 kcal/);

tabs[1].listeners.click();
assert.equal(fields['panel-beginner'].hidden, true);
assert.equal(fields['panel-intermediate'].hidden, false);
assert.equal(tabs[1].getAttribute('aria-selected'), 'true');
tabs[1].listeners.keydown({ key: 'ArrowRight', preventDefault() {} });
assert.equal(fields['panel-advanced'].hidden, false);
assert.equal(tabs[2].focused, true);
console.log(
    'PASS: password visibility, form validation, live preview, training tabs and keyboard navigation'
);
