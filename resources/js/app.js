import "bootstrap";
import $ from "jquery";
import { Alert, Toast } from "bootstrap";

window.$ = window.jQuery = $;

// ---------------------------------------------------------------------------
// Уведомление «Подписаться» (Bootstrap Toast)
// ---------------------------------------------------------------------------
const toastElement = document.getElementById("noticeToast");
if (toastElement) {
    const toast = Toast.getOrCreateInstance(toastElement, { delay: 4000 });

    const subscribeButton = document.getElementById("subscribeButton");
    if (subscribeButton) {
        subscribeButton.addEventListener("click", () => toast.show());
    }
}

// ---------------------------------------------------------------------------
// Подтверждение удаления объекта
// ---------------------------------------------------------------------------
document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// ---------------------------------------------------------------------------
// Автоматическое скрытие flash-сообщений
// ---------------------------------------------------------------------------
document.querySelectorAll(".alert-auto-dismiss").forEach((element) => {
    const alert = Alert.getOrCreateInstance(element);
    window.setTimeout(() => alert.close(), 5000);
});

// ---------------------------------------------------------------------------
// Предпросмотр загружаемого изображения
// ---------------------------------------------------------------------------
document.querySelectorAll("input[type='file'][data-preview]").forEach((input) => {
    const preview = document.querySelector(input.dataset.preview);
    if (!preview) return;

    input.addEventListener("change", () => {
        const file = input.files && input.files[0];
        if (!file) return;

        preview.src = URL.createObjectURL(file);
        preview.classList.remove("d-none");
    });
});

// ---------------------------------------------------------------------------
// Дополнительная проверка текстовых полей
// ---------------------------------------------------------------------------
const hasLetter = /\p{L}/u;
const hasHtmlTag = /<[^>]*>/;

document.querySelectorAll("[data-require-letter], [data-no-html]").forEach((field) => {
    const validate = () => {
        const value = field.value.trim();
        let message = "";

        if (value && field.hasAttribute("data-require-letter") && !hasLetter.test(value)) {
            message = "Поле должно содержать хотя бы одну букву.";
        }

        if (!message && value && field.hasAttribute("data-no-html") && hasHtmlTag.test(value)) {
            message = "HTML-теги в тексте недопустимы.";
        }

        field.setCustomValidity(message);
    };

    field.addEventListener("input", validate);
    validate();
});

// ---------------------------------------------------------------------------
// Проверка типа и размера загружаемого изображения
// ---------------------------------------------------------------------------
document.querySelectorAll("input[type='file'][data-max-size]").forEach((input) => {
    const validate = () => {
        const file = input.files && input.files[0];
        let message = "";

        if (file) {
            const maxSize = Number(input.dataset.maxSize);
            const allowedTypes = (input.dataset.allowedTypes || "")
                .split(",")
                .map((type) => type.trim())
                .filter(Boolean);

            if (maxSize && file.size > maxSize) {
                const megabytes = Math.round(maxSize / 1024 / 1024);
                message = `Файл больше ${megabytes} МБ.`;
            } else if (allowedTypes.length && !allowedTypes.includes(file.type)) {
                message = "Поддерживаются только JPG, PNG и WebP.";
            }
        }

        input.setCustomValidity(message);
    };

    input.addEventListener("change", validate);
    validate();
});

// ---------------------------------------------------------------------------
// HTML5-валидация формы в стиле Bootstrap
// ---------------------------------------------------------------------------
document.querySelectorAll("form.needs-validation").forEach((form) => {
    form.addEventListener(
        "submit",
        (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                const firstInvalid = form.querySelector(":invalid");
                if (firstInvalid) firstInvalid.focus();
            }
            form.classList.add("was-validated");
        },
        false
    );
});
