import { Directive } from 'vue';

const validateDirective: Directive = {
    mounted(el: any, binding: any) {
        const validate = () => {
            const value = el.value;
            const rules = binding.value;
            let hasError = false;

            if (
                el.nextElementSibling &&
                el.nextElementSibling.classList.contains("error-message")
            ) {
                el.nextElementSibling.remove();
            }
            el.classList.remove("is-invalid");

            if (rules.required && !value) {
                hasError = true;
                createErrorMessage(rules.required);
            }

            if (rules.length && value.length < rules.length && value) {
                hasError = true;
                createErrorMessage(
                    `Must be at least ${rules.length} characters`
                );
            }

            if (rules.email && value) {
                if (!/\S+@\S+\.\S+/.test(value)) {
                    hasError = true;
                    createErrorMessage("Email is invalid");
                }
            }

            if (!hasError) {
                el.classList.remove("is-invalid");
            } else {
                el.classList.add("is-invalid");
            }

            function createErrorMessage(message: string) {
                const errorElement = document.createElement("div");
                errorElement.classList.add("error-message", "text-danger");
                errorElement.textContent = message;
                el.parentNode.insertBefore(errorElement, el.nextSibling);
            }
        };

        el.addEventListener("input", validate);

        el.__validate__ = validate;
    },
    beforeUnmount(el: any) {
        el.removeEventListener("input", el.__validate__);
        delete el.__validate__;
    },
};

export default validateDirective;
