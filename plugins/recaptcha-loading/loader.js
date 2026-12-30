(function ({ src, selector, scriptId }) {
    const form = document.querySelector(selector);
    const captcha = form?.querySelector('.elementor-g-recaptcha');
    const step = captcha?.closest('.e-form__step');

    function loadApi() {
        if (document.getElementById(scriptId)) {
            return;
        }

        const script = document.createElement('script');
        script.id = scriptId;
        script.async = true;
        script.src = src;
        document.head.appendChild(script);
    }

    if (!step || !window.MutationObserver || !step.classList.contains('elementor-hidden')) {
        loadApi();
        return;
    }

    const observer = new window.MutationObserver(() => {
        if (!form.contains(step) || !step.classList.contains('elementor-hidden')) {
            observer.disconnect();
            loadApi();
        }
    });
    observer.observe(form, {
        subtree: true,
        childList: true,
        attributes: true,
        attributeFilter: ['class'],
    });
})
