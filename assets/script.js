// IWT topics: variables, arithmetic, functions, objects, DOM manipulation,
// getElementById(), querySelectorAll(), addEventListener(), textContent,
// classList, conditional statements, form validation and DOMContentLoaded.

const activityFactors = { low: 1.3, light: 1.5, moderate: 1.75, high: 2.0 };

function calculateCalories(age, sex, height, weight, activity) {
    if (
        !Number.isInteger(age) ||
        age < 19 ||
        age > 78 ||
        !Number.isFinite(height) ||
        height < 130 ||
        height > 220 ||
        !Number.isFinite(weight) ||
        weight < 35 ||
        weight > 200 ||
        !['male', 'female'].includes(sex) ||
        !Object.prototype.hasOwnProperty.call(activityFactors, activity)
    ) {
        return null;
    }
    const resting = 10 * weight + 6.25 * height - 5 * age + (sex === 'male' ? 5 : -161);
    return Math.round((resting * activityFactors[activity]) / 50) * 50;
}

// Run the following code once the HTML document is ready.
// This is plain JavaScript, not React's useEffect hook.
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Show and hide the password using DOM manipulation.
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        if (togglePassword && password) {
            togglePassword.addEventListener('click', function () {
                const visible = password.type === 'password';
                password.type = visible ? 'text' : 'password';
                togglePassword.textContent = visible ? 'Hide' : 'Show';
                togglePassword.setAttribute(
                    'aria-label',
                    visible ? 'Hide password' : 'Show password'
                );
            });
        }

        // 2. Validate confirm password before submitting registration.
        const registerForm = document.getElementById('registerForm');
        const confirmPassword = document.getElementById('confirmPassword');
        const formError = document.getElementById('formError');
        if (registerForm) {
            registerForm.addEventListener('submit', function (event) {
                if (password.value !== confirmPassword.value) {
                    event.preventDefault();
                    formError.textContent = 'Passwords do not match.';
                    confirmPassword.focus();
                } else {
                    formError.textContent = '';
                }
            });
        }

        // 3. Update the calorie preview on input/change without reloading the page.
        const fitnessForm = document.getElementById('fitnessForm');
        const preview = document.getElementById('livePreview');
        if (fitnessForm && preview) {
            function updatePreview() {
                const age = Number(document.getElementById('age').value);
                const sex = document.getElementById('sex').value;
                const height = Number(document.getElementById('height').value);
                const weight = Number(document.getElementById('weight').value);
                const activity = document.getElementById('activity').value;
                const estimate = calculateCalories(age, sex, height, weight, activity);

                if (estimate === null) {
                    preview.textContent =
                        'Fill in valid adult details to preview estimated maintenance energy.';
                } else if (estimate < 1500 || estimate > 4500) {
                    preview.textContent =
                        "This estimate is outside the demo calculator's display range. Individual assessment is recommended.";
                } else {
                    preview.textContent =
                        'Estimated maintenance energy: approximately ' +
                        estimate.toLocaleString('en-IN') +
                        ' kcal/day. Save to create your plan.';
                }
            }

            fitnessForm.addEventListener('input', updatePreview);
            fitnessForm.addEventListener('change', updatePreview);
            updatePreview();
        }

        // 4. Switch training tabs using classList and the hidden property.
        const tabs = document.querySelectorAll('#trainingTabs .tab');
        function showTraining(level) {
            tabs.forEach(function (tab) {
                const active = tab.dataset.level === level;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-selected', String(active));
                tab.tabIndex = active ? 0 : -1;
                document.getElementById('panel-' + tab.dataset.level).hidden = !active;
            });
        }
        tabs.forEach(function (tab, index) {
            tab.tabIndex = tab.getAttribute('aria-selected') === 'true' ? 0 : -1;
            tab.addEventListener('click', function () {
                showTraining(tab.dataset.level);
            });
            tab.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
                    event.preventDefault();
                    const step = event.key === 'ArrowRight' ? 1 : -1;
                    const next = tabs[(index + step + tabs.length) % tabs.length];
                    showTraining(next.dataset.level);
                    next.focus();
                }
            });
        });
    });
}

// Allows the same calculation function to be tested using Node.js, if available.
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { calculateCalories };
}
