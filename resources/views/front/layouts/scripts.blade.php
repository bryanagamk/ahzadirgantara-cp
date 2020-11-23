<script>
    function skrolto(el) {
        const element = document.querySelector(el);
        const offset = 90;
        const bodyRect = document.body.getBoundingClientRect().top;
        const elementRect = element.getBoundingClientRect().top;
        const elementPosition = elementRect - bodyRect;
        const offsetPosition = elementPosition - offset;
        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
        document.querySelectorAll('.nav-link').forEach(el => {
            el.classList.remove("border-b")
        })
    }

    function skrol(offsetPosition) {
        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    }

    let last_known_scroll_position = 0;
    let ticking = false;

    window.addEventListener('scroll', function(e) {
        last_known_scroll_position = window.scrollY;
        if (!ticking) {
            window.requestAnimationFrame(function() {
                doSomething(last_known_scroll_position);
                ticking = false;
            });
            ticking = true;
        }
    });

    if (document.body.getBoundingClientRect().top < -85){
        document.querySelector('nav').classList.add("bg-white")
        document.querySelector('nav').classList.add("shadow-lg")
    }
</script>