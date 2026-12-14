// Código JavaScript para el slider
const slides = document.querySelectorAll('.slide');
let currentSlide = 0;

function showSlide(n) {
    slides[currentSlide].classList.remove('active');
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}

function nextSlide() {
    showSlide(currentSlide + 1);
}

setInterval(nextSlide, 5000); // Cambia de slide cada 5 segundos

// Código JavaScript para el menú hamburguesa
const navToggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('nav');
const navLinks = document.querySelectorAll('nav a');

navToggle.addEventListener('click', () => {
    nav.classList.toggle('show');
});

navLinks.forEach(link => {
    link.addEventListener('click', () => {
        nav.classList.remove('show');
    });
});
window.onload = function () {
    // Obtener el botón de volver arriba
    var backToTopBtn = document.getElementById("back-to-top");

    // Mostrar/ocultar el botón en función del scroll
    window.onscroll = function () {
        if (
            document.body.scrollTop > 300 ||
            document.documentElement.scrollTop > 300
        ) {
            backToTopBtn.style.display = "block";
        } else {
            backToTopBtn.style.display = "none";
        }
    };

    // Función para desplazarse hacia arriba cuando se hace clic en el botón
    backToTopBtn.addEventListener("click", function () {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    });
};
document.querySelectorAll('.plan-duration-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const duration = btn.dataset.duration;
        document.querySelectorAll('.plan-duration-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.plan-price').forEach(priceEl => {
            const monthlyPrice = parseFloat(priceEl.dataset.monthlyPrice);
            const annualPrice = parseFloat(priceEl.dataset.annualPrice);

            if (duration === 'monthly') {
                priceEl.textContent = `$${monthlyPrice.toFixed(2)}/mes`;
                priceEl.classList.remove('annual-price');
            } else {
                priceEl.textContent = `$${annualPrice.toFixed(2)}/año`;
                priceEl.classList.add('annual-price');
            }
        });
    });
});

const header = document.getElementById('header');

window.addEventListener('scroll', function () {
    if (window.pageYOffset > 0) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Ejemplo de código para scroll suave
// Función para activar las animaciones
// Función para activar las animaciones
function activateAnimations() {
    const sections = document.querySelectorAll('.animate');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                } else {
                    entry.target.classList.remove('animated');
                }
            });
        },
        {
            rootMargin: '0px',
            threshold: 0.5, // Activar la animación cuando el 50% de la sección sea visible
        }
    );

    sections.forEach((section) => {
        observer.observe(section);
    });
}

// Iniciar las animaciones cuando la página carga
window.addEventListener('load', activateAnimations);

// Iniciar las animaciones cuando se haga scroll
window.addEventListener('scroll', activateAnimations);

