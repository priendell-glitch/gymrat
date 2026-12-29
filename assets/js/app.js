(() => {
    const dateLabel = document.querySelector('#today-label');
    if (dateLabel) {
        dateLabel.textContent = new Intl.DateTimeFormat(undefined, {
            weekday: 'short', month: 'short', day: 'numeric'
        }).format(new Date());
    }

    const heightField = document.querySelector('#height-cm');
    const weightField = document.querySelector('#weight-kg');
    const resultNumber = document.querySelector('#bmi-number');
    const resultCategory = document.querySelector('#bmi-category');
    const marker = document.querySelector('#scale-marker');
    if (heightField && weightField && resultNumber && resultCategory && marker) {
        const categoryFor = (bmi) => {
            if (bmi < 18.5) return 'Underweight';
            if (bmi < 25) return 'Healthy range';
            if (bmi < 30) return 'Overweight';
            return 'Obesity range';
        };
        const update = () => {
            const height = Number.parseFloat(heightField.value);
            const weight = Number.parseFloat(weightField.value);
            if (!height || !weight || height < 80 || height > 250 || weight < 25 || weight > 400) {
                resultNumber.textContent = '—';
                resultCategory.textContent = 'Enter your measurements';
                marker.style.left = '50%';
                return;
            }
            const bmi = weight / ((height / 100) ** 2);
            resultNumber.textContent = bmi.toFixed(1);
            resultCategory.textContent = categoryFor(bmi);
            marker.style.left = `${Math.max(3, Math.min(97, ((bmi - 14) / 26) * 100))}%`;
        };
        heightField.addEventListener('input', update);
        weightField.addEventListener('input', update);
    }

    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('#sidebar');
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('sidebar-open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        sidebar.querySelectorAll('.nav-link').forEach((link) => {
            link.addEventListener('click', () => {
                sidebar.classList.remove('sidebar-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }
})();
