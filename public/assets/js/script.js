let lastScrollTop = 0;
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', function () {
    let scrollTop = window.scrollY;

    // Add background when scrolled
    if (scrollTop > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }

    // Detect scroll direction
    if (scrollTop > lastScrollTop && scrollTop > 100) {
        // scrolling down
        navbar.classList.remove('show');
        navbar.classList.add('hide');
    } else {
        // scrolling up
        navbar.classList.remove('hide');
        navbar.classList.add('show');
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // avoid negative
});

if (document.querySelector('.teamSwiper')) {
    var swiper = new Swiper(".teamSwiper", {
        spaceBetween: 30,
        loop: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            0: {   // Extra small devices (phones)
                slidesPerView: 1,
                spaceBetween: 10
            },
            576: { // Small devices (portrait tablets & large phones)
                slidesPerView: 1,
                spaceBetween: 15
            },
            768: { // Tablets
                slidesPerView: 2,
                spaceBetween: 20
            },
            992: { // Laptops & up
                slidesPerView: 3,
                spaceBetween: 30
            }
        }
    });
}

document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const faqItem = button.parentElement;
        faqItem.classList.toggle('active');
    });
});


function selectOption(option) {
    console.log('Selected option:', option);
    // Add your logic here for handling the selected option
    // You can store the selection and move to the next question

    // Example: highlight selected option
    const buttons = document.querySelectorAll('.option-btn');
    buttons.forEach(btn => btn.style.backgroundColor = '#f4c430');

    event.target.style.backgroundColor = '#e6b129';

    // Auto-advance to next question after selection (optional)
    setTimeout(() => {
        nextQuestion();
    }, 500);
}

function nextQuestion() {
    console.log('Moving to next question');
    // Add your logic here for navigating to the next question
}

function previousQuestion() {
    console.log('Moving to previous question');
    // Add your logic here for navigating to the previous question
}