document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-course-outline]').forEach((form) => {
        const list = form.querySelector('[data-course-outline-list]');
        if (!list) return;

        const refresh = () => {
            const items = Array.from(list.querySelectorAll('[data-course-outline-item]'));
            items.forEach((item, index) => {
                const number = item.querySelector('[data-course-outline-number]');
                const up = item.querySelector('[data-course-outline-up]');
                const down = item.querySelector('[data-course-outline-down]');
                if (number) number.textContent = String(index + 1);
                if (up) up.disabled = index === 0;
                if (down) down.disabled = index === items.length - 1;
            });
        };

        list.addEventListener('click', (event) => {
            const item = event.target.closest('[data-course-outline-item]');
            if (!item) return;

            if (event.target.closest('[data-course-outline-up]') && item.previousElementSibling) {
                list.insertBefore(item, item.previousElementSibling);
            }

            if (event.target.closest('[data-course-outline-down]') && item.nextElementSibling) {
                list.insertBefore(item.nextElementSibling, item);
            }

            refresh();
        });

        refresh();
    });
});
