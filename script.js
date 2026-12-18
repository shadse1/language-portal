document.addEventListener("DOMContentLoaded", () => {
    // 1. Слайдер отзывов на главной
    const slides = document.querySelectorAll(".slide");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    let currentSlide = 0;

    if (slides.length > 0 && prevBtn && nextBtn) {
        const showSlide = (index) => {
            slides.forEach(s => s.classList.remove("active"));
            slides[index].classList.add("active");
        };

        prevBtn.addEventListener("click", () => {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        });

        nextBtn.addEventListener("click", () => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        });
    }

    // 2. Калькулятор стоимости на странице курсов
    const calcCourse = document.getElementById("calcCourse");
    const calcCount = document.getElementById("calcCount");
    const calcTariff = document.getElementById("calcTariff");
    const countDisplay = document.getElementById("countDisplay");
    const totalPrice = document.getElementById("totalPrice");

    const prices = {
        english: { economy: 500, comfort: 550, intensive: 650 },
        chinese: { economy: 700, comfort: 760, intensive: 820 },
        italian: { economy: 650, comfort: 720, intensive: 800 },
        spanish: { economy: 600, comfort: 700, intensive: 780 }
    };

    if (calcCourse && calcCount && calcTariff) {
        const updatePrice = () => {
            const lang = calcCourse.value;
            const count = parseInt(calcCount.value);
            const tariff = calcTariff.value;
            countDisplay.textContent = count;
            const result = prices[lang][tariff] * count;
            totalPrice.textContent = result;
        };

        calcCourse.addEventListener("change", updatePrice);
        calcCount.addEventListener("input", updatePrice);
        calcTariff.addEventListener("change", updatePrice);
        updatePrice();
    }

    // 3. Валидация формы записи на бесплатный урок
    const signupForm = document.getElementById("signupForm");
    if (signupForm) {
        signupForm.addEventListener("submit", (e) => {
            let isValid = true;

            const nameInput = document.getElementById("full_name");
            const phoneInput = document.getElementById("phone");
            const emailInput = document.getElementById("email");
            const courseInput = document.getElementById("course_id");
            const agreeInput = document.getElementById("agree");

            const nameError = document.getElementById("nameError");
            const phoneError = document.getElementById("phoneError");
            const emailError = document.getElementById("emailError");
            const courseError = document.getElementById("courseError");
            const agreeError = document.getElementById("agreeError");

            // Очистка старых ошибок
            nameError.textContent = "";
            phoneError.textContent = "";
            emailError.textContent = "";
            courseError.textContent = "";
            agreeError.textContent = "";

            // Проверка ФИО (только кириллица и пробелы)
            const nameRegex = /^[А-Яа-яЁё\s]+$/;
            if (!nameInput.value.trim()) {
                nameError.textContent = "Введите ФИО.";
                isValid = false;
            } else if (!nameRegex.test(nameInput.value.trim())) {
                nameError.textContent = "ФИО должно содержать только русские буквы и пробелы.";
                isValid = false;
            }

            // Проверка телефона +7(XXX)-XXX-XX-XX
            const phoneRegex = /^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/;
            if (!phoneInput.value.trim()) {
                phoneError.textContent = "Введите номер телефона.";
                isValid = false;
            } else if (!phoneRegex.test(phoneInput.value.trim())) {
                phoneError.textContent = "Формат телефона должен быть строго +7(XXX)-XXX-XX-XX";
                isValid = false;
            }

            // Проверка Email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailInput.value.trim()) {
                emailError.textContent = "Введите адрес электронной почты.";
                isValid = false;
            } else if (!emailRegex.test(emailInput.value.trim())) {
                emailError.textContent = "Введите корректный email (например, user@mail.ru).";
                isValid = false;
            }

            // Проверка выбора курса
            if (!courseInput.value) {
                courseError.textContent = "Выберите курс из списка.";
                isValid = false;
            }

            // Проверка согласия
            if (!agreeInput.checked) {
                agreeError.textContent = "Необходимо согласие на обработку персональных данных.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});
